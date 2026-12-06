<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use JsonException;
use RuntimeException;

/**
 * The OpenAPI document, with the lookups the generator needs.
 */
final class Spec
{
    private const string REF_PREFIX = '#/components/schemas/';

    private const array HTTP_METHODS = ['get', 'post', 'put', 'patch', 'delete'];

    /** Schemas the runtime implements by hand. */
    private const array HAND_WRITTEN = ['Money', 'ErrorResponse', 'FieldError', 'ValidationErrors'];

    /** @var array<string, array<mixed>> */
    private array $schemas = [];

    /** @var list<Operation> */
    private array $operations = [];

    /** @var list<string> */
    private array $webhookSchemas = [];

    /**
     * @param array<mixed> $document
     */
    public function __construct(array $document)
    {
        $components = Json::mapAt($document, 'components', '#');
        foreach (Json::mapAt($components, 'schemas', '#/components') as $name => $schema) {
            $name = (string) $name;
            $this->schemas[$name] = Json::map($schema, self::REF_PREFIX . $name);
        }

        foreach (Json::mapAt($document, 'paths', '#') as $path => $pathItem) {
            $path = (string) $path;
            foreach (Json::map($pathItem, $path) as $method => $operation) {
                $method = (string) $method;
                if (in_array($method, self::HTTP_METHODS, true)) {
                    $this->operations[] = $this->readOperation($path, $method, Json::map($operation, $path . ' ' . $method));
                }
            }
        }

        foreach (self::refsIn(Json::mapAt($document, 'webhooks', '#')) as $name) {
            $this->webhookSchemas[] = $name;
        }
    }

    public static function fromFile(string $path): self
    {
        $json = file_get_contents($path);
        if ($json === false) {
            throw new RuntimeException(sprintf('Cannot read %s.', $path));
        }

        try {
            return new self(Json::map(json_decode($json, true, 512, JSON_THROW_ON_ERROR), $path));
        } catch (JsonException $e) {
            throw new RuntimeException(sprintf('%s is not valid JSON: %s', $path, $e->getMessage()), 0, $e);
        }
    }

    /**
     * @return array<mixed>
     */
    public function schema(string $name): array
    {
        return $this->schemas[$name] ?? throw new RuntimeException(sprintf('Unknown schema "%s".', $name));
    }

    /**
     * @return list<Operation>
     */
    public function operations(): array
    {
        return $this->operations;
    }

    public function isEnum(string $name): bool
    {
        return isset($this->schema($name)['enum']);
    }

    public function isHandWritten(string $name): bool
    {
        return in_array($name, self::HAND_WRITTEN, true);
    }

    /**
     * The result schema of a `*Page` list wrapper, or null when the schema isn't one.
     */
    public function pageItem(string $name): ?string
    {
        if (!str_ends_with($name, 'Page')) {
            return null;
        }
        $properties = Json::mapAt($this->schema($name), 'properties', $name);
        $results = Json::map($properties['results'] ?? null, $name . '.results');

        return self::refName(Json::mapAt($results, 'items', $name . '.results'));
    }

    /**
     * @return list<string> enum schema names, sorted
     */
    public function enumNames(): array
    {
        $names = array_keys(array_filter($this->schemas, static fn(array $schema): bool => isset($schema['enum'])));
        sort($names);

        return $names;
    }

    /**
     * Object schemas reachable from success responses and webhooks, without
     * page wrappers and hand-written schemas.
     *
     * @return list<string>
     */
    public function responseSchemaNames(): array
    {
        $roots = $this->webhookSchemas;
        foreach ($this->operations as $operation) {
            foreach ($operation->responses as $schema) {
                if ($schema !== null) {
                    array_push($roots, ...self::refsIn($schema));
                }
            }
        }

        return $this->objectClosure($roots);
    }

    /**
     * Object schemas reachable from request bodies.
     *
     * @return list<string>
     */
    public function requestSchemaNames(): array
    {
        $roots = [];
        foreach ($this->operations as $operation) {
            if ($operation->requestSchema !== null) {
                $roots[] = $operation->requestSchema;
            }
        }

        return $this->objectClosure($roots);
    }

    /**
     * @param array<mixed> $schema
     */
    public static function refName(array $schema): ?string
    {
        $ref = $schema['$ref'] ?? null;
        if (!is_string($ref)) {
            return null;
        }
        if (!str_starts_with($ref, self::REF_PREFIX)) {
            throw new RuntimeException(sprintf('Unsupported reference "%s".', $ref));
        }

        return substr($ref, strlen(self::REF_PREFIX));
    }

    /**
     * @return list<string> every schema name referenced anywhere inside $node
     */
    public static function refsIn(mixed $node): array
    {
        if (!is_array($node)) {
            return [];
        }

        $refs = [];
        $ref = self::refName($node);
        if ($ref !== null) {
            $refs[] = $ref;
        }
        foreach ($node as $child) {
            array_push($refs, ...self::refsIn($child));
        }

        return $refs;
    }

    /**
     * @param list<string> $roots
     *
     * @return list<string> sorted
     */
    private function objectClosure(array $roots): array
    {
        $seen = [];
        $pending = $roots;
        while ($pending !== []) {
            $name = array_pop($pending);
            if (isset($seen[$name])) {
                continue;
            }
            $seen[$name] = true;
            array_push($pending, ...self::refsIn($this->schema($name)));
        }

        $names = array_values(array_filter(
            array_keys($seen),
            fn(string $name): bool => !$this->isEnum($name) && !$this->isHandWritten($name) && $this->pageItem($name) === null,
        ));
        sort($names);

        return $names;
    }

    /**
     * @param array<mixed> $operation
     */
    private function readOperation(string $path, string $method, array $operation): Operation
    {
        $where = $path . ' ' . $method;
        $id = Json::string($operation, 'operationId', $where);
        $tags = Json::stringList($operation, 'tags', $where);

        $pathParams = [];
        $queryParams = [];
        foreach (Json::listAt($operation, 'parameters', $where) as $parameter) {
            $parameter = Json::map($parameter, $where . ' parameter');
            $in = Json::string($parameter, 'in', $where);
            match ($in) {
                'path' => $pathParams[] = Json::string($parameter, 'name', $where),
                'query' => $queryParams[] = $parameter,
                default => throw new RuntimeException(sprintf('%s: unsupported parameter location "%s".', $id, $in)),
            };
        }

        $requestSchema = null;
        if (isset($operation['requestBody'])) {
            $content = Json::mapAt(Json::mapAt($operation, 'requestBody', $where), 'content', $where);
            $json = Json::mapAt($content, 'application/json', $where);
            $requestSchema = self::refName(Json::mapAt($json, 'schema', $where))
                ?? throw new RuntimeException(sprintf('%s: request body must reference a schema.', $id));
        }

        $responses = [];
        foreach (Json::mapAt($operation, 'responses', $where) as $status => $response) {
            $status = (string) $status;
            if (!str_starts_with($status, '2')) {
                continue;
            }
            $response = Json::map($response, $where . ' ' . $status);
            $content = isset($response['content']) ? Json::mapAt($response, 'content', $where) : [];
            $responses[(int) $status] = isset($content['application/json'])
                ? Json::mapAt(Json::map($content['application/json'], $where), 'schema', $where)
                : null;
        }

        return new Operation(
            id: $id,
            tag: $tags[0] ?? throw new RuntimeException(sprintf('%s has no tag.', $id)),
            method: strtoupper($method),
            path: $path,
            summary: Json::optionalString($operation, 'summary') ?? '',
            description: Json::optionalString($operation, 'description') ?? '',
            deprecated: ($operation['deprecated'] ?? false) === true,
            pathParams: $pathParams,
            queryParams: $queryParams,
            requestSchema: $requestSchema,
            responses: $responses,
        );
    }
}
