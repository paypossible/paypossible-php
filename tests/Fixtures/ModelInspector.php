<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

use BackedEnum;
use ReflectionNamedType;
use ReflectionObject;
use ReflectionProperty;
use ReflectionUnionType;

/**
 * Walks a hydrated result and reports what a fully conforming response
 * wouldn't produce: fields the model doesn't know (left in `$extra`), and
 * enum-typed properties holding a raw string (a value the enum lacks).
 */
final class ModelInspector
{
    /**
     * @return list<string> one line per problem, naming its path
     */
    public static function problems(mixed $value, string $path = '$'): array
    {
        if (is_array($value)) {
            $problems = [];
            foreach ($value as $key => $item) {
                array_push($problems, ...self::problems($item, $path . '[' . $key . ']'));
            }

            return $problems;
        }

        if (!is_object($value) || !str_starts_with($value::class, 'PayPossible\\') || $value instanceof BackedEnum) {
            return [];
        }

        $problems = [];
        foreach ((new ReflectionObject($value))->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            $name = $property->getName();
            $item = $property->getValue($value);

            if ($name === 'extra' && is_array($item) && $item !== []) {
                $problems[] = sprintf('%s->extra has unknown fields: %s', $path, implode(', ', array_map(strval(...), array_keys($item))));

                continue;
            }

            if (is_string($item) && self::isEnumTyped($property)) {
                $problems[] = sprintf('%s->%s holds "%s", which its enum lacks', $path, $name, $item);
            }

            array_push($problems, ...self::problems($item, $path . '->' . $name));
        }

        return $problems;
    }

    private static function isEnumTyped(ReflectionProperty $property): bool
    {
        $type = $property->getType();
        $types = $type instanceof ReflectionUnionType ? $type->getTypes() : [$type];

        foreach ($types as $part) {
            if ($part instanceof ReflectionNamedType && !$part->isBuiltin() && is_subclass_of($part->getName(), BackedEnum::class)) {
                return true;
            }
        }

        return false;
    }
}
