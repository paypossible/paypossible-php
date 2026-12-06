<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use Nette\PhpGenerator\ClassType;
use Nette\PhpGenerator\PhpFile;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\ErrorMapper;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Support\Created;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;
use RuntimeException;

/**
 * Writes one resource class per tag, with a method per operation.
 */
final class ResourceWriter
{
    private string $className = '';

    /** @var array<string, string> imported class → alias, for classes whose name clashes with the resource's */
    private array $aliases = [];

    public function __construct(
        private readonly Spec $spec,
        private readonly TypeMapper $mapper,
        private readonly RequestWriter $requests,
    ) {}

    public static function className(string $resource): string
    {
        return Naming::pascal($resource);
    }

    /**
     * @param list<array{Operation, string}> $operations each operation with its method name
     * @param list<string>                   $traits     hand-written traits to mix in
     */
    public function write(string $resource, array $operations, array $traits = []): PhpFile
    {
        $this->className = self::className($resource);
        $this->aliases = [];

        [$file, $namespace] = Writer::file('PayPossible\Resource');
        $class = $namespace->addClass($this->className);
        $class->setFinal();
        $class->addComment(sprintf('The %s operations of the PayPossible API.', $resource));

        $constructor = $class->addMethod('__construct');
        $constructor->addPromotedParameter('transport')->setPrivate()->setReadOnly()->setType(Transport::class);

        foreach ($traits as $trait) {
            $class->addTrait($trait);
        }

        $uses = [Transport::class, PayPossibleException::class, ...$traits];
        Naming::assertUnique(array_map(static fn(array $entry): string => $entry[1], $operations), $resource);
        foreach ($operations as [$operation, $methodName]) {
            array_push($uses, ...$this->addMethod($class, $operation, $methodName));
        }
        foreach ($this->aliases as $aliased => $alias) {
            $namespace->addUse($aliased, $alias);
        }
        Writer::import($namespace, array_values(array_diff(array_unique($uses), array_keys($this->aliases))));

        return $file;
    }

    /**
     * The name to use in code for an imported class. PHP class names are
     * case-insensitive, so a class named like the resource (the `OTP` model
     * in the `Otp` resource) is imported under an alias.
     */
    private function ref(string $class): string
    {
        $short = TypeMapper::short($class);
        if (strcasecmp($short, $this->className) !== 0) {
            return $short;
        }

        return $this->aliases[$class] ??= $short . (str_contains($class, '\\Request\\') ? 'Input' : 'Model');
    }

    /**
     * @return list<string> classes the method uses
     */
    private function addMethod(ClassType $class, Operation $operation, string $methodName): array
    {
        $method = $class->addMethod($methodName);
        $uses = [];
        $docParams = [];
        $callArgs = [sprintf("'%s'", $operation->method)];

        // Path
        if ($operation->pathParams === []) {
            $callArgs[] = sprintf("'%s'", $operation->path);
        } else {
            $pairs = [];
            foreach ($operation->pathParams as $parameter) {
                $name = Naming::camel($parameter);
                $method->addParameter($name)->setType('string');
                $docParams[] = sprintf('@param string $%s', $name);
                $pairs[] = sprintf("'%s' => \$%s", $parameter, $name);
            }
            $callArgs[] = sprintf("Path::expand('%s', [%s])", $operation->path, implode(', ', $pairs));
            $uses[] = Path::class;
        }

        // Body
        if ($operation->requestSchema !== null) {
            $requestClass = $this->mapper->classFor($operation->requestSchema);
            $short = $this->ref($requestClass);
            $parameter = $method->addParameter('body')->setType($requestClass . '|array');
            if (!$this->requests->hasRequiredFields($operation->requestSchema)) {
                $parameter->setDefaultValue([]);
            }
            $docParams[] = sprintf('@param %s|array<mixed> $body an array is sent as-is, for fields newer than this SDK', $short);
            $callArgs[] = 'body: $body';
            $uses[] = $requestClass;
        }

        // Query
        if ($operation->queryParams !== []) {
            $queryClass = TypeMapper::QUERY_NS . '\\' . QueryWriter::className($operation);
            $short = $this->ref($queryClass);
            $method->addParameter('query')->setType('?' . $queryClass)->setDefaultValue(null);
            $docParams[] = sprintf('@param ?%s $query filters, ordering and page size', $short);
            $callArgs[] = sprintf('query: ($query ?? new %s())->toArray()', $short);
            $uses[] = $queryClass;
        }

        $call = sprintf('$this->transport->request(%s)', implode(', ', $callArgs));
        [$returnType, $returnDoc, $body, $returnUses] = $this->response($operation, $call);
        array_push($uses, ...$returnUses);

        $throws = self::throws($operation);
        array_push($uses, ...array_keys($throws));

        $method->setReturnType($returnType);
        $method->setBody($body);
        $method->addComment($this->docblock($operation, $docParams, $returnDoc, $throws));

        return $uses;
    }

    /**
     * The exceptions an operation's documented error responses become, in
     * status order, each with what it stands for: its error codes, or field
     * errors. The class for a code is ErrorMapper's, so the docs match what
     * is thrown.
     *
     * @return array<class-string, list<string>> exception class → descriptions
     */
    private static function throws(Operation $operation): array
    {
        $errors = $operation->errors;
        ksort($errors);

        $throws = [];
        foreach ($errors as $status => $error) {
            if ($error['fieldErrors']) {
                $throws[ValidationException::class][] = 'field errors; see errors()';
            }
            foreach ($error['codes'] as $code) {
                $throws[ErrorMapper::exceptionClass($status, $code)][] = sprintf('`%s`', $code);
            }
        }

        return $throws;
    }

    /**
     * @return array{string, ?string, string, list<string>} return type, return doc, body, uses
     */
    private function response(Operation $operation, string $call): array
    {
        $schemas = array_filter($operation->responses, static fn(?array $schema): bool => $schema !== null);

        if ($schemas === []) {
            return ['void', null, $call . ';', []];
        }

        $refs = array_values(array_unique(array_map(static fn(array $schema): ?string => Spec::refName($schema), $schemas)));
        $statuses = array_keys($schemas);

        // Returns an existing object (200) or creates one (201).
        if ($statuses === [200, 201] && count($refs) === 1 && $refs[0] !== null) {
            $class = $this->mapper->classFor($refs[0]);
            $short = $this->ref($class);

            return [
                Created::class,
                sprintf('Created<%s> the object, and whether it was created (201) rather than already existing (200)', $short),
                sprintf("\$response = %s;\n\nreturn new Created(%s::fromArray(\$response->object()), \$response->statusCode() === 201);", $call, $short),
                [$class, Created::class],
            ];
        }

        if (count($schemas) !== 1) {
            throw new RuntimeException(sprintf('%s: unsupported mix of success responses.', $operation->id));
        }
        $schema = array_values($schemas)[0];
        $ref = Spec::refName($schema);

        if ($ref !== null) {
            $item = $this->spec->pageItem($ref);
            if ($item !== null) {
                $class = $this->mapper->classFor($item);
                $short = $this->ref($class);

                return [
                    Paginator::class,
                    sprintf('Paginator<%s> the first page, already fetched; iterate for every result', $short),
                    sprintf(
                        "\$response = %s;\n\nreturn new Paginator(\$this->transport, Page::fromArray(\$response->object(), %2\$s::fromArray(...)), %2\$s::fromArray(...));",
                        $call,
                        $short,
                    ),
                    [$class, Paginator::class, Page::class],
                ];
            }

            $class = $this->mapper->classFor($ref);

            return [$class, null, sprintf('return %s::fromArray(%s->object());', $this->ref($class), $call), [$class]];
        }

        if (($schema['type'] ?? null) === 'array') {
            $item = Spec::refName(Json::mapAt($schema, 'items', $operation->id))
                ?? throw new RuntimeException(sprintf('%s: list responses must reference a schema.', $operation->id));
            $class = $this->mapper->classFor($item);
            $short = $this->ref($class);

            return ['array', sprintf('list<%s>', $short), sprintf('return array_map(%s::fromArray(...), %s->objects());', $short, $call), [$class]];
        }

        [$inner, $nullable] = TypeMapper::unwrap($schema);
        if (($inner['type'] ?? null) === 'object' && !isset($inner['properties'])) {
            return $nullable
                ? ['?array', 'array<mixed>|null', sprintf("\$response = %s;\n\nreturn \$response->data === null ? null : \$response->object();", $call), []]
                : ['array', 'array<mixed>', sprintf('return %s->object();', $call), []];
        }

        throw new RuntimeException(sprintf('%s: unsupported response schema.', $operation->id));
    }

    /**
     * @param list<string>                      $params
     * @param array<class-string, list<string>> $throws
     */
    private function docblock(Operation $operation, array $params, ?string $returnDoc, array $throws): string
    {
        $lines = [];
        if ($operation->summary !== '') {
            $lines[] = Writer::doc($operation->summary) . (str_ends_with($operation->summary, '.') ? '' : '.');
            $lines[] = '';
        }
        if ($operation->description !== '') {
            $lines[] = Writer::doc($operation->description);
            $lines[] = '';
        }
        $lines[] = sprintf('`%s %s` (%s)', $operation->method, $operation->path, $operation->id);
        $lines[] = '';
        if ($operation->deprecated) {
            $lines[] = '@deprecated see the operation description for its sunset date';
        }
        array_push($lines, ...$params);
        if ($returnDoc !== null) {
            $lines[] = '@return ' . $returnDoc;
        }
        foreach ($throws as $class => $descriptions) {
            $lines[] = sprintf('@throws %s %s', $this->ref($class), implode(', ', $descriptions));
        }
        $lines[] = '@throws PayPossibleException any other failure, e.g. a network error';

        return implode("\n", $lines);
    }
}
