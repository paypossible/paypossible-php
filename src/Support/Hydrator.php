<?php

declare(strict_types=1);

namespace PayPossible\Support;

use BackedEnum;
use DateTimeImmutable;
use InvalidArgumentException;
use PayPossible\Exception\UnexpectedResponseException;

/**
 * Typed readers used by generated models to build themselves from decoded
 * JSON.
 *
 * Each reader takes the JSON object, a key and a context ("Lead") used in
 * error messages. Readers for required fields throw when the key is missing
 * or null; the nullable variants return null instead. A value of the wrong
 * JSON type always throws, naming the field ("Lead.amount").
 */
final class Hydrator
{
    /** @var list<string> */
    private const array DATETIME_FORMATS = ['Y-m-d\TH:i:s.uP', 'Y-m-d\TH:i:sP'];

    /**
     * @param array<mixed> $data
     */
    public static function string(array $data, string $key, string $context): string
    {
        return self::nullableString($data, $key, $context) ?? throw self::missing($key, $context);
    }

    /**
     * @param array<mixed> $data
     */
    public static function nullableString(array $data, string $key, string $context): ?string
    {
        $value = $data[$key] ?? null;
        if ($value === null || is_string($value)) {
            return $value;
        }

        throw self::wrongType($key, $context, 'a string', $value);
    }

    /**
     * @param array<mixed> $data
     */
    public static function int(array $data, string $key, string $context): int
    {
        return self::nullableInt($data, $key, $context) ?? throw self::missing($key, $context);
    }

    /**
     * @param array<mixed> $data
     */
    public static function nullableInt(array $data, string $key, string $context): ?int
    {
        $value = $data[$key] ?? null;
        if ($value === null || is_int($value)) {
            return $value;
        }

        throw self::wrongType($key, $context, 'an integer', $value);
    }

    /**
     * @param array<mixed> $data
     */
    public static function bool(array $data, string $key, string $context): bool
    {
        return self::nullableBool($data, $key, $context) ?? throw self::missing($key, $context);
    }

    /**
     * @param array<mixed> $data
     */
    public static function nullableBool(array $data, string $key, string $context): ?bool
    {
        $value = $data[$key] ?? null;
        if ($value === null || is_bool($value)) {
            return $value;
        }

        throw self::wrongType($key, $context, 'a boolean', $value);
    }

    /**
     * An ISO 8601 datetime with an offset, e.g. "2026-12-02T15:04:05.123456+00:00".
     *
     * @param array<mixed> $data
     */
    public static function dateTime(array $data, string $key, string $context): DateTimeImmutable
    {
        return self::nullableDateTime($data, $key, $context) ?? throw self::missing($key, $context);
    }

    /**
     * @param array<mixed> $data
     */
    public static function nullableDateTime(array $data, string $key, string $context): ?DateTimeImmutable
    {
        $value = self::nullableString($data, $key, $context);
        if ($value === null) {
            return null;
        }

        foreach (self::DATETIME_FORMATS as $format) {
            $parsed = DateTimeImmutable::createFromFormat($format, $value);
            if ($parsed !== false && DateTimeImmutable::getLastErrors() === false) {
                return $parsed;
            }
        }

        throw self::wrongType($key, $context, 'an ISO 8601 datetime', $value);
    }

    /**
     * A calendar date, "YYYY-MM-DD", as midnight in the default time zone.
     *
     * @param array<mixed> $data
     */
    public static function date(array $data, string $key, string $context): DateTimeImmutable
    {
        return self::nullableDate($data, $key, $context) ?? throw self::missing($key, $context);
    }

    /**
     * @param array<mixed> $data
     */
    public static function nullableDate(array $data, string $key, string $context): ?DateTimeImmutable
    {
        $value = self::nullableString($data, $key, $context);
        if ($value === null) {
            return null;
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($parsed === false || $parsed->format('Y-m-d') !== $value) {
            throw self::wrongType($key, $context, 'a YYYY-MM-DD date', $value);
        }

        return $parsed;
    }

    /**
     * @param array<mixed> $data
     */
    public static function money(array $data, string $key, string $context): Money
    {
        return self::nullableMoney($data, $key, $context) ?? throw self::missing($key, $context);
    }

    /**
     * @param array<mixed> $data
     */
    public static function nullableMoney(array $data, string $key, string $context): ?Money
    {
        $value = self::nullableMap($data, $key, $context);
        if ($value === null) {
            return null;
        }

        try {
            return Money::fromArray($value);
        } catch (InvalidArgumentException $e) {
            throw new UnexpectedResponseException(sprintf('%s.%s is not a valid money object: %s', $context, $key, $e->getMessage()), null, $e);
        }
    }

    /**
     * A known value becomes its enum case; a value added to the API after
     * this SDK was generated stays a string.
     *
     * @template T of BackedEnum
     *
     * @param array<mixed>    $data
     * @param class-string<T> $enum
     *
     * @return T|string
     */
    public static function enum(array $data, string $key, string $context, string $enum): BackedEnum|string
    {
        return self::nullableEnum($data, $key, $context, $enum) ?? throw self::missing($key, $context);
    }

    /**
     * @template T of BackedEnum
     *
     * @param array<mixed>    $data
     * @param class-string<T> $enum
     *
     * @return T|string|null
     */
    public static function nullableEnum(array $data, string $key, string $context, string $enum): BackedEnum|string|null
    {
        $value = self::nullableString($data, $key, $context);
        if ($value === null) {
            return null;
        }

        return $enum::tryFrom($value) ?? $value;
    }

    /**
     * A nested object, built by the given factory (a model's fromArray).
     *
     * @template T
     *
     * @param array<mixed>              $data
     * @param callable(array<mixed>): T $factory
     *
     * @return T
     */
    public static function object(array $data, string $key, string $context, callable $factory): mixed
    {
        return self::nullableObject($data, $key, $context, $factory) ?? throw self::missing($key, $context);
    }

    /**
     * @template T
     *
     * @param array<mixed>              $data
     * @param callable(array<mixed>): T $factory
     *
     * @return T|null
     */
    public static function nullableObject(array $data, string $key, string $context, callable $factory): mixed
    {
        $value = self::nullableMap($data, $key, $context);

        return $value === null ? null : $factory($value);
    }

    /**
     * A list of objects, each built by the given factory.
     *
     * @template T
     *
     * @param array<mixed>              $data
     * @param callable(array<mixed>): T $factory
     *
     * @return list<T>
     */
    public static function objectList(array $data, string $key, string $context, callable $factory): array
    {
        return self::nullableObjectList($data, $key, $context, $factory) ?? throw self::missing($key, $context);
    }

    /**
     * @template T
     *
     * @param array<mixed>              $data
     * @param callable(array<mixed>): T $factory
     *
     * @return list<T>|null
     */
    public static function nullableObjectList(array $data, string $key, string $context, callable $factory): ?array
    {
        $value = $data[$key] ?? null;
        if ($value === null) {
            return null;
        }
        if (!is_array($value) || !array_is_list($value)) {
            throw self::wrongType($key, $context, 'a list', $value);
        }

        $items = [];
        foreach ($value as $index => $item) {
            if (!is_array($item)) {
                throw self::wrongType($key . '.' . $index, $context, 'an object', $item);
            }
            $items[] = $factory($item);
        }

        return $items;
    }

    /**
     * A free-form JSON object, e.g. a merchant's `ping_fields`.
     *
     * @param array<mixed> $data
     *
     * @return array<mixed>
     */
    public static function map(array $data, string $key, string $context): array
    {
        return self::nullableMap($data, $key, $context) ?? throw self::missing($key, $context);
    }

    /**
     * @param array<mixed> $data
     *
     * @return array<mixed>|null
     */
    public static function nullableMap(array $data, string $key, string $context): ?array
    {
        $value = $data[$key] ?? null;
        if ($value === null) {
            return null;
        }
        if (!is_array($value) || ($value !== [] && array_is_list($value))) {
            throw self::wrongType($key, $context, 'an object', $value);
        }

        return $value;
    }

    /**
     * Any JSON value, as decoded; null when the key is missing.
     *
     * @param array<mixed> $data
     */
    public static function mixed(array $data, string $key): mixed
    {
        return $data[$key] ?? null;
    }

    /**
     * The keys the model doesn't know, e.g. fields added to the API after this
     * SDK was generated.
     *
     * @param array<mixed> $data
     * @param list<string> $known
     *
     * @return array<mixed>
     */
    public static function extra(array $data, array $known): array
    {
        return array_diff_key($data, array_flip($known));
    }

    private static function missing(string $key, string $context): UnexpectedResponseException
    {
        return new UnexpectedResponseException(sprintf('%s.%s is missing or null in the response.', $context, $key));
    }

    private static function wrongType(string $key, string $context, string $expected, mixed $value): UnexpectedResponseException
    {
        return new UnexpectedResponseException(sprintf(
            '%s.%s should be %s, got %s.',
            $context,
            $key,
            $expected,
            is_string($value) ? sprintf('"%s"', mb_strimwidth($value, 0, 40, '…')) : get_debug_type($value),
        ));
    }
}
