<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use Nette\PhpGenerator\PhpFile;
use PayPossible\Support\Redact;

/**
 * Writes response models: readonly classes built from decoded JSON.
 */
final class ModelWriter
{
    public function __construct(
        private readonly Spec $spec,
        private readonly TypeMapper $mapper,
    ) {}

    public function write(string $schemaName): PhpFile
    {
        $schema = $this->spec->schema($schemaName);
        $fields = $this->fields($schemaName);
        Naming::assertUnique([...array_map(static fn(Field $field): string => $field->name, $fields), 'extra'], $schemaName);

        [$file, $namespace] = Writer::file(TypeMapper::MODEL_NS);
        $class = $namespace->addClass($schemaName);
        $class->setFinal()->setReadOnly();
        $description = Json::optionalString($schema, 'description');
        if ($description !== null) {
            $class->addComment(Writer::doc($description));
        }

        $uses = [];
        foreach ($fields as $field) {
            array_push($uses, ...$field->uses);
        }
        Writer::import($namespace, array_values(array_unique($uses)));

        $class->addConstant('FIELDS', array_map(static fn(Field $field): string => $field->key, $fields))
            ->setPrivate()
            ->setType('array')
            ->addComment('@var list<string> the JSON keys this model reads');

        $constructor = $class->addMethod('__construct');
        $constructor->addComment(Writer::paramDocs($fields) . "\n@param array<mixed> \$extra JSON fields this SDK version doesn't know");
        foreach ($fields as $field) {
            $constructor->addPromotedParameter($field->name)->setType($field->type);
        }
        $constructor->addPromotedParameter('extra')->setType('array')->setDefaultValue([]);

        $fromArray = $class->addMethod('fromArray')->setStatic()->setReturnType('self');
        $fromArray->addComment('@param array<mixed> $data the decoded JSON object');
        $fromArray->addParameter('data')->setType('array');
        $fromArray->setBody(self::constructorCall($fields));

        if (Writer::addDebugInfo($class, $schemaName, $fields)) {
            Writer::import($namespace, [Redact::class]);
        }

        return $file;
    }

    /**
     * @return list<Field>
     */
    public function fields(string $schemaName): array
    {
        $schema = $this->spec->schema($schemaName);
        $required = isset($schema['required']) ? Json::stringList($schema, 'required', $schemaName) : [];

        $fields = [];
        foreach (Json::mapAt($schema, 'properties', $schemaName) as $key => $property) {
            $key = (string) $key;
            $fields[] = $this->mapper->modelField($schemaName, $key, Json::map($property, $schemaName . '.' . $key), in_array($key, $required, true));
        }

        return $fields;
    }

    /**
     * @param list<Field> $fields
     */
    public static function constructorCall(array $fields, bool $withExtra = true): string
    {
        $lines = ['return new self('];
        foreach ($fields as $field) {
            $lines[] = sprintf('    %s: %s,', $field->name, $field->hydrate);
        }
        if ($withExtra) {
            $lines[] = '    extra: Hydrator::extra($data, self::FIELDS),';
        }
        $lines[] = ');';

        return implode("\n", $lines);
    }
}
