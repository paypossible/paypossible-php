<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

use BackedEnum;
use DateTimeImmutable;
use DateTimeInterface;
use PayPossible\Support\Money;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;
use ReflectionUnionType;
use RuntimeException;

/**
 * Builds a generated request object with only its required fields, each
 * filled with a plain value of its type; nested request objects are built
 * the same way.
 */
final class RequestBuilder
{
    /**
     * @template T of object
     *
     * @param class-string<T> $class
     *
     * @return T
     */
    public static function minimal(string $class): object
    {
        $reflection = new ReflectionClass($class);
        $arguments = [];
        foreach ($reflection->getConstructor()?->getParameters() ?? [] as $parameter) {
            if (!$parameter->isOptional()) {
                $arguments[$parameter->getName()] = self::valueFor($parameter);
            }
        }

        return $reflection->newInstanceArgs($arguments);
    }

    private static function valueFor(ReflectionParameter $parameter): mixed
    {
        $type = $parameter->getType();
        if ($type === null || $type->allowsNull()) {
            return null;
        }

        $names = [];
        foreach ($type instanceof ReflectionUnionType ? $type->getTypes() : [$type] as $part) {
            if ($part instanceof ReflectionNamedType) {
                $names[] = $part->getName();
            }
        }

        foreach ($names as $name) {
            if (str_starts_with($name, 'PayPossible\\Request\\') && class_exists($name)) {
                return self::minimal($name);
            }
        }

        return match (true) {
            in_array('string', $names, true) => 'x',
            in_array('int', $names, true) => 1,
            in_array('bool', $names, true) => true,
            in_array('array', $names, true) => [],
            in_array(Money::class, $names, true) => Money::of(1),
            in_array(DateTimeInterface::class, $names, true) => new DateTimeImmutable('2026-01-01'),
            default => self::enumCase($names, $parameter),
        };
    }

    /**
     * @param list<string> $names
     */
    private static function enumCase(array $names, ReflectionParameter $parameter): BackedEnum
    {
        foreach ($names as $name) {
            if (is_subclass_of($name, BackedEnum::class)) {
                return $name::cases()[0];
            }
        }

        throw new RuntimeException(sprintf('No test value for $%s of type %s.', $parameter->getName(), implode('|', $names)));
    }
}
