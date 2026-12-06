<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use RuntimeException;

/**
 * Strict accessors for the decoded OpenAPI document, so the generator fails
 * loudly on a shape it doesn't expect instead of generating wrong code.
 */
final class Json
{
    /**
     * A JSON object. PHP turns numeric keys such as "201" into ints, so cast
     * keys to string where it matters.
     *
     * @return array<mixed>
     */
    public static function map(mixed $value, string $where): array
    {
        if (!is_array($value) || ($value !== [] && array_is_list($value))) {
            throw new RuntimeException(sprintf('Expected an object at %s.', $where));
        }

        return $value;
    }

    /**
     * @param array<mixed> $parent
     *
     * @return array<mixed>
     */
    public static function mapAt(array $parent, string $key, string $where): array
    {
        return self::map($parent[$key] ?? [], $where . '.' . $key);
    }

    /**
     * @return list<mixed>
     */
    public static function list(mixed $value, string $where): array
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new RuntimeException(sprintf('Expected a list at %s.', $where));
        }

        return $value;
    }

    /**
     * @param array<mixed> $parent
     *
     * @return list<mixed>
     */
    public static function listAt(array $parent, string $key, string $where): array
    {
        return self::list($parent[$key] ?? [], $where . '.' . $key);
    }

    /**
     * @param array<mixed> $parent
     */
    public static function string(array $parent, string $key, string $where): string
    {
        $value = $parent[$key] ?? null;
        if (!is_string($value)) {
            throw new RuntimeException(sprintf('Expected a string at %s.%s.', $where, $key));
        }

        return $value;
    }

    /**
     * @param array<mixed> $parent
     */
    public static function optionalString(array $parent, string $key): ?string
    {
        $value = $parent[$key] ?? null;

        return is_string($value) ? $value : null;
    }

    /**
     * @param array<mixed> $parent
     *
     * @return list<string>
     */
    public static function stringList(array $parent, string $key, string $where): array
    {
        $strings = [];
        foreach (self::listAt($parent, $key, $where) as $index => $item) {
            if (!is_string($item)) {
                throw new RuntimeException(sprintf('Expected a string at %s.%s.%d.', $where, $key, $index));
            }
            $strings[] = $item;
        }

        return $strings;
    }
}
