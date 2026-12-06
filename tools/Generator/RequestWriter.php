<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use JsonSerializable;
use Nette\PhpGenerator\Literal;
use Nette\PhpGenerator\PhpFile;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Redact;

/**
 * Writes request bodies: readonly classes that serialize to the JSON the
 * API expects. Optional fields default to Omit::Value and are left out.
 */
final class RequestWriter
{
    public function __construct(
        private readonly Spec $spec,
        private readonly TypeMapper $mapper,
        private readonly ModelWriter $models,
    ) {}

    /**
     * @param bool $alsoResponse the schema is also returned by an operation, so it gets fromArray()
     */
    public function write(string $schemaName, bool $alsoResponse): PhpFile
    {
        $schema = $this->spec->schema($schemaName);
        $fields = $this->fields($schemaName);
        Naming::assertUnique(array_map(static fn(Field $field): string => $field->name, $fields), $schemaName);

        [$file, $namespace] = Writer::file(TypeMapper::REQUEST_NS);
        $class = $namespace->addClass($schemaName);
        $class->setFinal()->setReadOnly()->addImplement(JsonSerializable::class);
        $description = Json::optionalString($schema, 'description');
        if ($description !== null) {
            $class->addComment(Writer::doc($description));
        }

        $uses = [JsonSerializable::class];
        foreach ($fields as $field) {
            array_push($uses, ...$field->uses);
        }

        $constructor = $class->addMethod('__construct');
        if ($fields !== []) {
            $constructor->addComment(Writer::paramDocs($fields));
        }
        foreach ($fields as $field) {
            $parameter = $constructor->addPromotedParameter($field->name)->setType($field->type);
            if ($field->default !== null) {
                $parameter->setDefaultValue(new Literal($field->default));
            }
        }

        $serialize = $class->addMethod('jsonSerialize')->setReturnType('array');
        $serialize->addComment('@return array<string, mixed>');
        $lines = ['return ['];
        foreach ($fields as $field) {
            $lines[] = sprintf("    '%s' => %s,", $field->key, $field->serialize);
        }
        $lines[] = '];';
        $serialize->setBody(implode("\n", $lines));

        if ($alsoResponse) {
            $responseFields = $this->models->fields($schemaName);
            foreach ($responseFields as $field) {
                array_push($uses, ...$field->uses);
            }
            $fromArray = $class->addMethod('fromArray')->setStatic()->setReturnType('self');
            $fromArray->addComment('@param array<mixed> $data the decoded JSON object');
            $fromArray->addParameter('data')->setType('array');
            $fromArray->setBody(ModelWriter::constructorCall($responseFields, false));
            $uses[] = Hydrator::class;
        }

        if (Writer::addDebugInfo($class, $schemaName, $fields)) {
            $uses[] = Redact::class;
        }

        Writer::import($namespace, array_values(array_unique($uses)));

        return $file;
    }

    /**
     * Required fields first, so optional ones can have defaults.
     *
     * @return list<Field>
     */
    private function fields(string $schemaName): array
    {
        $schema = $this->spec->schema($schemaName);
        $required = isset($schema['required']) ? Json::stringList($schema, 'required', $schemaName) : [];

        $requiredFields = [];
        $optionalFields = [];
        foreach (Json::mapAt($schema, 'properties', $schemaName) as $key => $property) {
            $key = (string) $key;
            $isRequired = in_array($key, $required, true);
            $field = $this->mapper->requestField($key, Json::map($property, $schemaName . '.' . $key), $isRequired);
            if ($isRequired) {
                $requiredFields[] = $field;
            } else {
                $optionalFields[] = $field;
            }
        }

        return [...$requiredFields, ...$optionalFields];
    }

    public function hasRequiredFields(string $schemaName): bool
    {
        $schema = $this->spec->schema($schemaName);

        return isset($schema['required']) && Json::stringList($schema, 'required', $schemaName) !== [];
    }
}
