<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use DateTimeImmutable;
use DateTimeInterface;
use PayPossible\Support\FieldRequirements;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;
use RuntimeException;

/**
 * Maps OpenAPI property schemas to PHP fields.
 *
 * Three contexts type the same schema differently: response models are
 * strict about what they return, request bodies accept the forms the API
 * accepts, and list queries make every filter optional.
 */
final class TypeMapper
{
    public const string ENUM_NS = 'PayPossible\Enum';
    public const string MODEL_NS = 'PayPossible\Model';
    public const string REQUEST_NS = 'PayPossible\Request';
    public const string QUERY_NS = 'PayPossible\Query';

    /** Free-form objects mapping application fields to whether they're required. */
    private const array FIELD_REQUIREMENTS = ['ping_fields', 'apply_fields'];

    /** @var array<string, array{values: list<string>, description: string, ordering: bool}> */
    private array $inlineEnums = [];

    /** @var array<string, true> */
    private readonly array $requestSchemas;

    public function __construct(private readonly Spec $spec)
    {
        $this->requestSchemas = array_fill_keys($spec->requestSchemaNames(), true);
    }

    /**
     * Enums declared inline in the spec (e.g. a settings `language`, each
     * list's `ordering`), collected while mapping.
     *
     * @return array<string, array{values: list<string>, description: string, ordering: bool}>
     */
    public function inlineEnums(): array
    {
        ksort($this->inlineEnums);

        return $this->inlineEnums;
    }

    /**
     * The fully qualified class for a schema.
     */
    public function classFor(string $schema): string
    {
        return match (true) {
            $schema === 'Money' => Money::class,
            $this->spec->isEnum($schema) => self::ENUM_NS . '\\' . $schema,
            isset($this->requestSchemas[$schema]) => self::REQUEST_NS . '\\' . $schema,
            default => self::MODEL_NS . '\\' . $schema,
        };
    }

    /**
     * @param array<mixed> $property
     */
    public function modelField(string $context, string $key, array $property, bool $required): Field
    {
        [$schema, $nullable] = self::unwrap($property);
        $base = $this->base($schema, 'model', $key);
        $nullable = $nullable || !$required;

        if ($base->reader === null) {
            throw new RuntimeException(sprintf('%s.%s: this schema can\'t appear in a response.', $context, $key));
        }

        $args = sprintf("\$data, '%s', '%s'", $key, $context);
        $hydrate = match ($base->reader) {
            'mixed' => sprintf("Hydrator::mixed(\$data, '%s')", $key),
            default => sprintf(
                'Hydrator::%s(%s%s)',
                $nullable ? 'nullable' . ucfirst($base->reader) : $base->reader,
                $args,
                $base->readerArg === null ? '' : ', ' . $base->readerArg,
            ),
        };

        return $this->field($key, $property, $base, $nullable, false, null, $hydrate, [Hydrator::class]);
    }

    /**
     * @param array<mixed> $property
     */
    public function requestField(string $key, array $property, bool $required): Field
    {
        [$schema, $nullable] = self::unwrap($property);
        $base = $this->base($schema, 'request', $key);
        $name = Naming::camel($key);

        $serialize = $base->isDate
            ? sprintf("\$this->%1\$s instanceof DateTimeInterface ? \$this->%1\$s->format('Y-m-d') : \$this->%1\$s", $name)
            : '$this->' . $name;

        return $this->field(
            $key,
            $property,
            $base,
            $nullable,
            !$required,
            $required ? null : 'Omit::Value',
            '',
            $required ? [] : [Omit::class],
            $serialize,
        );
    }

    /**
     * @param array<mixed> $parameter an OpenAPI query parameter object
     */
    public function queryField(string $operationId, array $parameter): Field
    {
        $key = Json::string($parameter, 'name', $operationId);
        $property = Json::mapAt($parameter, 'schema', $operationId . '.' . $key);
        [$schema, ] = self::unwrap($property);

        $base = $key === 'ordering'
            ? $this->orderingEnum($operationId, $schema)
            : $this->base($schema, 'query', $key);

        return $this->field($key, $property + ['description' => Json::optionalString($parameter, 'description') ?? ''], $base, true, false, 'null', '', [], '$this->' . Naming::camel($key));
    }

    /**
     * Splits `anyOf: [X, {type: null}]` into X and whether null is allowed.
     *
     * @param array<mixed> $schema
     *
     * @return array{array<mixed>, bool}
     */
    public static function unwrap(array $schema): array
    {
        if (isset($schema['allOf'])) {
            $parts = Json::listAt($schema, 'allOf', 'allOf');
            if (count($parts) !== 1) {
                throw new RuntimeException('Only allOf with a single member is supported.');
            }

            return [Json::map($parts[0], 'allOf.0'), false];
        }

        if (!isset($schema['anyOf'])) {
            return [$schema, false];
        }

        $members = [];
        $nullable = false;
        foreach (Json::listAt($schema, 'anyOf', 'anyOf') as $member) {
            $member = Json::map($member, 'anyOf member');
            if (($member['type'] ?? null) === 'null') {
                $nullable = true;
            } else {
                $members[] = $member;
            }
        }

        return [count($members) === 1 ? $members[0] : ['anyOf' => $members], $nullable];
    }

    /**
     * @param array<mixed> $schema
     * @param 'model'|'request'|'query' $context
     */
    private function base(array $schema, string $context, string $key): BaseType
    {
        $ref = Spec::refName($schema);
        if ($ref !== null) {
            return $this->refType($ref, $context, $key);
        }

        if (isset($schema['anyOf'])) {
            return $this->unionType(Json::listAt($schema, 'anyOf', $key), $context, $key);
        }

        $type = $schema['type'] ?? null;

        return match ($type) {
            'string' => $this->stringType($schema, $context, $key),
            'integer' => new BaseType(['int'], null, 'int'),
            'boolean' => new BaseType(['bool'], null, 'bool'),
            'array' => $this->arrayType(Json::mapAt($schema, 'items', $key), $context, $key),
            'object' => match (true) {
                isset($schema['properties']) => throw new RuntimeException(sprintf('%s: inline objects are only supported as money inputs.', $key)),
                $context === 'model' && in_array($key, self::FIELD_REQUIREMENTS, true) => new BaseType(
                    [FieldRequirements::class],
                    null,
                    'object',
                    'FieldRequirements::fromArray(...)',
                    [FieldRequirements::class],
                ),
                default => new BaseType(['array'], ['array<mixed>'], 'map'),
            },
            null => new BaseType(['mixed'], null, 'mixed'),
            default => throw new RuntimeException(sprintf('%s: unsupported type "%s".', $key, is_string($type) ? $type : get_debug_type($type))),
        };
    }

    /**
     * @param 'model'|'request'|'query' $context
     */
    private function refType(string $ref, string $context, string $key): BaseType
    {
        $class = $this->classFor($ref);

        if ($ref === 'Money') {
            return $context === 'model'
                ? new BaseType([$class], null, 'money', null, [$class])
                : new BaseType([$class, 'int', 'string'], null, null, null, [$class]);
        }

        if ($this->spec->isEnum($ref)) {
            return new BaseType([$class, 'string'], null, 'enum', self::short($class) . '::class', [$class]);
        }

        if ($this->spec->pageItem($ref) !== null) {
            throw new RuntimeException(sprintf('%s: a page can\'t be a property.', $key));
        }

        return new BaseType([$class], null, 'object', self::short($class) . '::fromArray(...)', [$class]);
    }

    /**
     * @param list<mixed>               $members
     * @param 'model'|'request'|'query' $context
     */
    private function unionType(array $members, string $context, string $key): BaseType
    {
        $types = [];
        $refs = [];
        foreach ($members as $member) {
            $member = Json::map($member, $key);
            $ref = Spec::refName($member);
            $refs[] = $ref;
            $type = $member['type'] ?? null;
            $types[] = $ref !== null ? 'ref' : (is_string($type) ? $type : 'untyped');
        }

        // A money input: {amount, currency}, a bare number or a decimal string.
        sort($types);
        if ($types === ['number', 'object', 'string']) {
            if ($context === 'model') {
                throw new RuntimeException(sprintf('%s: money inputs can\'t appear in a response.', $key));
            }

            return new BaseType([Money::class, 'int', 'string'], null, null, null, [Money::class]);
        }

        // A value from one of several enums, e.g. a webhook's status per its type.
        $enumRefs = array_filter($refs, fn(?string $ref): bool => $ref !== null && $this->spec->isEnum($ref));
        if (count($enumRefs) === count($members)) {
            return new BaseType(['string'], null, 'string');
        }

        throw new RuntimeException(sprintf('%s: unsupported union of %s.', $key, implode(', ', $types)));
    }

    /**
     * @param array<mixed>      $schema
     * @param 'model'|'request'|'query' $context
     */
    private function stringType(array $schema, string $context, string $key): BaseType
    {
        if (isset($schema['enum'])) {
            $name = Naming::pascal($key);
            $this->registerInlineEnum($name, Json::stringList($schema, 'enum', $key), Json::optionalString($schema, 'description') ?? '', false);
            $class = self::ENUM_NS . '\\' . $name;

            return new BaseType([$class, 'string'], null, 'enum', $name . '::class', [$class]);
        }

        $format = $schema['format'] ?? null;
        if ($format === 'date-time' || $format === 'date') {
            return $context === 'model'
                ? new BaseType([DateTimeImmutable::class], null, $format === 'date' ? 'date' : 'dateTime', null, [DateTimeImmutable::class])
                : new BaseType([DateTimeInterface::class, 'string'], null, null, null, [DateTimeInterface::class], $format === 'date');
        }

        return new BaseType(['string'], null, 'string');
    }

    /**
     * @param array<mixed>      $items
     * @param 'model'|'request'|'query' $context
     */
    private function arrayType(array $items, string $context, string $key): BaseType
    {
        $item = $this->base($items, $context, $key);

        if ($context === 'model') {
            if ($item->reader !== 'object' || $item->readerArg === null) {
                throw new RuntimeException(sprintf('%s: response lists must hold objects.', $key));
            }

            return new BaseType(['array'], ['list<' . self::docOf($item) . '>'], 'objectList', $item->readerArg, $item->uses);
        }

        return new BaseType(['array'], ['list<' . self::docOf($item) . '>'], null, null, $item->uses);
    }

    /**
     * @param array<mixed> $schema the unwrapped `ordering` parameter schema
     */
    private function orderingEnum(string $operationId, array $schema): BaseType
    {
        if (isset($schema['const']) && is_string($schema['const'])) {
            $values = [$schema['const']];
        } else {
            $values = Json::stringList($schema, 'enum', $operationId . '.ordering');
        }

        $name = Naming::pascal((string) preg_replace('/^list/', '', $operationId)) . 'Ordering';
        $this->registerInlineEnum($name, $values, sprintf('Sort orders for %s.', $operationId), true);
        $class = self::ENUM_NS . '\\' . $name;

        return new BaseType([$class], null, null, null, [$class]);
    }

    /**
     * @param list<string> $values
     */
    private function registerInlineEnum(string $name, array $values, string $description, bool $ordering): void
    {
        $existing = $this->inlineEnums[$name] ?? null;
        if ($existing !== null && $existing['values'] !== $values) {
            throw new RuntimeException(sprintf('Inline enum %s is declared twice with different values.', $name));
        }
        if ($this->hasSchema($name)) {
            throw new RuntimeException(sprintf('Inline enum %s clashes with a schema of the same name.', $name));
        }

        $this->inlineEnums[$name] = ['values' => $values, 'description' => $description, 'ordering' => $ordering];
    }

    private function hasSchema(string $name): bool
    {
        try {
            $this->spec->schema($name);

            return true;
        } catch (RuntimeException) {
            return false;
        }
    }

    /**
     * @param array<mixed> $property
     * @param list<string>         $extraUses
     */
    private function field(
        string $key,
        array $property,
        BaseType $base,
        bool $nullable,
        bool $omittable,
        ?string $default,
        string $hydrate,
        array $extraUses,
        string $serialize = '',
    ): Field {
        $native = $base->native;
        $doc = $base->doc;

        if ($native !== ['mixed']) {
            if ($nullable) {
                $native[] = 'null';
                if ($doc !== null) {
                    $doc[] = 'null';
                }
            }
            if ($omittable) {
                $native[] = Omit::class;
                if ($doc !== null) {
                    $doc[] = 'Omit';
                }
            }
        }

        $description = Json::optionalString($property, 'description') ?? '';

        return new Field(
            name: Naming::camel($key),
            key: $key,
            type: count($native) === 2 && in_array('null', $native, true)
                ? '?' . implode('', array_diff($native, ['null']))
                : implode('|', $native),
            docType: $doc === null ? null : implode('|', $doc),
            description: trim((string) preg_replace('/\s+/', ' ', $description)),
            default: $default,
            hydrate: $hydrate,
            serialize: $serialize,
            uses: array_values(array_unique([...$base->uses, ...$extraUses])),
        );
    }

    private static function docOf(BaseType $type): string
    {
        return implode('|', $type->doc ?? array_map(self::short(...), $type->native));
    }

    public static function short(string $class): string
    {
        $position = strrpos($class, '\\');

        return $position === false ? $class : substr($class, $position + 1);
    }
}
