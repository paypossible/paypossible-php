<?php

declare(strict_types=1);

namespace PayPossible\Http;

use BackedEnum;
use DateTimeInterface;
use InvalidArgumentException;
use JsonException;
use JsonSerializable;
use PayPossible\Support\Omit;
use stdClass;

/**
 * Encodes request bodies and decodes response bodies.
 *
 * Encoding leaves out keys whose value is Omit::Value but keeps null, so an
 * update can tell "leave unchanged" from "clear". An empty top-level payload
 * is sent as `{}`, since every request body is a JSON object.
 */
final class JsonEncoder
{
    public const string DATETIME_FORMAT = 'Y-m-d\TH:i:s.uP';

    private const int ENCODE_FLAGS = JSON_THROW_ON_ERROR
        | JSON_UNESCAPED_SLASHES
        | JSON_UNESCAPED_UNICODE
        | JSON_PRESERVE_ZERO_FRACTION;

    private const int DECODE_FLAGS = JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING;

    /**
     * @throws InvalidArgumentException when the payload can't be encoded
     */
    public static function encode(mixed $payload): string
    {
        $normalized = self::normalize($payload);
        if ($normalized === []) {
            $normalized = new stdClass();
        }

        try {
            return json_encode($normalized, self::ENCODE_FLAGS);
        } catch (JsonException $e) {
            throw new InvalidArgumentException('Request body could not be encoded as JSON: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Decodes JSON into arrays and scalars. Large integers become strings.
     *
     * @throws JsonException when the text isn't valid JSON
     */
    public static function decode(string $json): mixed
    {
        return json_decode($json, true, 512, self::DECODE_FLAGS);
    }

    private static function normalize(mixed $value): mixed
    {
        if ($value instanceof JsonSerializable) {
            $serialized = self::normalize($value->jsonSerialize());

            return $serialized === [] ? new stdClass() : $serialized;
        }

        if (is_array($value)) {
            $result = [];
            foreach ($value as $key => $item) {
                if ($item === Omit::Value) {
                    continue;
                }
                $result[$key] = self::normalize($item);
            }

            if (array_is_list($value)) {
                return array_values($result);
            }

            // A map whose fields were all omitted is still an object: `{}`, not `[]`.
            return $result === [] ? new stdClass() : $result;
        }

        return match (true) {
            $value === Omit::Value => throw new InvalidArgumentException('Omit::Value can only be used as an object field value.'),
            $value instanceof BackedEnum => $value->value,
            $value instanceof DateTimeInterface => $value->format(self::DATETIME_FORMAT),
            $value === null, is_scalar($value), $value instanceof stdClass => $value,
            default => throw new InvalidArgumentException(sprintf(
                'Request body contains an unsupported value of type %s.',
                get_debug_type($value),
            )),
        };
    }
}
