<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

use RuntimeException;

/**
 * Reads example payloads from spec/openapi.json, so tests use the API's own
 * documented responses.
 */
final class SpecExamples
{
    /** @var array<mixed>|null */
    private static ?array $document = null;

    /**
     * The example body of an operation's response.
     *
     * @return array<mixed>
     */
    public static function response(string $operationId, int $status): array
    {
        foreach (self::operations() as $operation) {
            if (($operation['operationId'] ?? null) !== $operationId) {
                continue;
            }

            $example = self::dig($operation, ['responses', (string) $status, 'content', 'application/json', 'example']);
            if (!is_array($example)) {
                throw new RuntimeException(sprintf('%s has no %d example.', $operationId, $status));
            }

            return $example;
        }

        throw new RuntimeException(sprintf('Unknown operation %s.', $operationId));
    }

    /**
     * @param array<mixed> $node
     * @param list<string> $path
     */
    private static function dig(array $node, array $path): mixed
    {
        $current = $node;
        foreach ($path as $key) {
            if (!is_array($current) || !array_key_exists($key, $current)) {
                return null;
            }
            $current = $current[$key];
        }

        return $current;
    }

    /**
     * @return list<array<mixed>>
     */
    private static function operations(): array
    {
        $operations = [];
        $paths = self::document()['paths'] ?? [];
        foreach (is_array($paths) ? $paths : [] as $pathItem) {
            foreach (is_array($pathItem) ? $pathItem : [] as $operation) {
                if (is_array($operation) && isset($operation['operationId'])) {
                    $operations[] = $operation;
                }
            }
        }

        return $operations;
    }

    /**
     * @return array<mixed>
     */
    private static function document(): array
    {
        if (self::$document === null) {
            $json = file_get_contents(dirname(__DIR__, 2) . '/spec/openapi.json');
            $document = json_decode((string) $json, true, 512, JSON_THROW_ON_ERROR);
            self::$document = is_array($document) ? $document : [];
        }

        return self::$document;
    }
}
