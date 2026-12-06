<?php

declare(strict_types=1);

namespace PayPossible\Http;

use BackedEnum;
use DateTimeInterface;
use InvalidArgumentException;
use PayPossible\Support\Omit;

/**
 * Builds query strings the way the API expects them.
 *
 * PHP's http_build_query() doesn't fit: it writes lists as `status[0]=…`
 * and booleans as `1`/`0`. The API wants a repeated key per value
 * (`status=sent&status=approved`) and `true`/`false`.
 */
final class QueryEncoder
{
    /** The API matches at most this many values per repeated filter. */
    public const int MAX_VALUES = 50;

    public const string DATETIME_FORMAT = 'Y-m-d\TH:i:s.uP';

    /**
     * @param array<string, mixed> $params null and Omit values are left out
     *
     * @throws InvalidArgumentException for a value that can't be sent, or a list
     *                                  with more than MAX_VALUES values
     */
    public static function encode(array $params): string
    {
        $pairs = [];

        foreach ($params as $name => $value) {
            if ($value === null || $value === Omit::Value) {
                continue;
            }

            if (is_array($value)) {
                if (!array_is_list($value)) {
                    throw new InvalidArgumentException(sprintf(
                        'Query parameter "%s" must be a list of values, not a map.',
                        $name,
                    ));
                }
                if (count($value) > self::MAX_VALUES) {
                    throw new InvalidArgumentException(sprintf(
                        'Query parameter "%s" has %d values; the API accepts at most %d.',
                        $name,
                        count($value),
                        self::MAX_VALUES,
                    ));
                }

                foreach ($value as $item) {
                    $pairs[] = rawurlencode($name) . '=' . rawurlencode(self::scalar($name, $item));
                }

                continue;
            }

            $pairs[] = rawurlencode($name) . '=' . rawurlencode(self::scalar($name, $value));
        }

        return implode('&', $pairs);
    }

    private static function scalar(string $name, mixed $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            is_string($value) => $value,
            is_int($value) => (string) $value,
            $value instanceof BackedEnum => (string) $value->value,
            $value instanceof DateTimeInterface => $value->format(self::DATETIME_FORMAT),
            default => throw new InvalidArgumentException(sprintf(
                'Query parameter "%s" has an unsupported value of type %s.',
                $name,
                get_debug_type($value),
            )),
        };
    }
}
