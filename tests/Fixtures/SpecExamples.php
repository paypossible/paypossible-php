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

            $example = self::dig(self::responses($operation)[$status] ?? [], ['content', 'application/json', 'example']);
            if (!is_array($example)) {
                throw new RuntimeException(sprintf('%s has no %d example.', $operationId, $status));
            }

            return $example;
        }

        throw new RuntimeException(sprintf('Unknown operation %s.', $operationId));
    }

    /**
     * Every documented success response body.
     *
     * @return iterable<string, array{string, string, string, int, array<mixed>}> operationId, method, path, status, body
     */
    public static function successExamples(): iterable
    {
        foreach (self::operationsWithRoute() as [$method, $path, $operation]) {
            foreach (self::responses($operation) as $status => $response) {
                $example = self::dig($response, ['content', 'application/json', 'example']);
                if ($status < 300 && is_array($example)) {
                    $id = self::operationId($operation);
                    yield sprintf('%s %d', $id, $status) => [$id, $method, $path, $status, $example];
                }
            }
        }
    }

    /**
     * Every documented error response body, once: a shared response's
     * examples (`components.responses`) under its name and each status it is
     * used with, an operation's own under the operation.
     *
     * @return iterable<string, array{string, int, array<mixed>}> where it's documented, status, body
     */
    public static function errorExamples(): iterable
    {
        $shared = [];
        foreach (self::operationsWithRoute() as [, , $operation]) {
            $all = $operation['responses'] ?? [];
            foreach (is_array($all) ? $all : [] as $status => $response) {
                $status = (int) $status;
                if ($status < 400 || !is_array($response)) {
                    continue;
                }
                $ref = $response['$ref'] ?? null;
                if (is_string($ref)) {
                    $shared[sprintf('%s %d', self::responseName($ref), $status)] = [$status, self::resolve($response)];
                } else {
                    yield from self::examplesOf(self::operationId($operation) . ' ' . $status, $status, $response);
                }
            }
        }

        ksort($shared);
        foreach ($shared as $where => [$status, $response]) {
            yield from self::examplesOf($where, $status, $response);
        }
    }

    /**
     * Every operation's error responses, with shared ones resolved.
     *
     * @return iterable<string, array{int, array<mixed>}> status, response
     */
    public static function errorResponses(): iterable
    {
        foreach (self::operationsWithRoute() as [, , $operation]) {
            foreach (self::responses($operation) as $status => $response) {
                if ($status >= 400) {
                    yield sprintf('%s %d', self::operationId($operation), $status) => [$status, $response];
                }
            }
        }
    }

    /**
     * The names of the shared responses in `components.responses`.
     *
     * @return list<string>
     */
    public static function sharedResponseNames(): array
    {
        $responses = self::dig(self::document(), ['components', 'responses']);

        return is_array($responses) ? array_map(strval(...), array_keys($responses)) : [];
    }

    /**
     * The names of the shared responses operations refer to.
     *
     * @return list<string>
     */
    public static function referencedResponseNames(): array
    {
        $names = [];
        foreach (self::operationsWithRoute() as [, , $operation]) {
            $all = $operation['responses'] ?? [];
            foreach (is_array($all) ? $all : [] as $response) {
                $ref = is_array($response) ? ($response['$ref'] ?? null) : null;
                if (is_string($ref)) {
                    $names[] = self::responseName($ref);
                }
            }
        }

        return array_values(array_unique($names));
    }

    /**
     * The status each error code is documented with, read from the `ErrorCode`
     * schema's descriptions ("401: …").
     *
     * @return array<string, int>
     */
    public static function errorCodeStatuses(): array
    {
        $descriptions = self::dig(self::document(), ['components', 'schemas', 'ErrorCode', 'x-enum-descriptions']);
        $statuses = [];
        foreach (is_array($descriptions) ? $descriptions : [] as $code => $description) {
            if (is_string($description) && preg_match('/^(\d{3}):/', $description, $match) === 1) {
                $statuses[(string) $code] = (int) $match[1];
            }
        }

        return $statuses;
    }

    /**
     * @param array<mixed> $response
     *
     * @return iterable<string, array{string, int, array<mixed>}>
     */
    private static function examplesOf(string $where, int $status, array $response): iterable
    {
        $examples = self::dig($response, ['content', 'application/json', 'examples']);
        foreach (is_array($examples) ? $examples : [] as $name => $example) {
            $body = is_array($example) ? ($example['value'] ?? null) : null;
            if (is_array($body)) {
                yield sprintf('%s %s', $where, $name) => [$where, $status, $body];
            }
        }
    }

    private static function responseName(string $ref): string
    {
        $prefix = '#/components/responses/';
        if (!str_starts_with($ref, $prefix)) {
            throw new RuntimeException(sprintf('Unsupported response $ref %s.', $ref));
        }

        return substr($ref, strlen($prefix));
    }

    /**
     * Every documented webhook body.
     *
     * @return iterable<string, array{array<mixed>}>
     */
    public static function webhookExamples(): iterable
    {
        $webhooks = self::document()['webhooks'] ?? [];
        foreach (is_array($webhooks) ? $webhooks : [] as $webhook => $item) {
            $examples = is_array($item) ? self::dig($item, ['post', 'requestBody', 'content', 'application/json', 'examples']) : null;
            foreach (is_array($examples) ? $examples : [] as $name => $example) {
                $body = is_array($example) ? ($example['value'] ?? null) : null;
                if (is_array($body)) {
                    yield sprintf('%s %s', $webhook, $name) => [$body];
                }
            }
        }
    }

    /**
     * @return list<array{string, string, array<mixed>}> method (upper case), path, operation
     */
    private static function operationsWithRoute(): array
    {
        $operations = [];
        $paths = self::document()['paths'] ?? [];
        foreach (is_array($paths) ? $paths : [] as $path => $pathItem) {
            foreach (is_array($pathItem) ? $pathItem : [] as $method => $operation) {
                if (is_array($operation) && isset($operation['operationId'])) {
                    $operations[] = [strtoupper((string) $method), (string) $path, $operation];
                }
            }
        }

        return $operations;
    }

    /**
     * An operation's responses by status, with shared `$ref` responses
     * (`#/components/responses/…`) resolved.
     *
     * @param array<mixed> $operation
     *
     * @return array<int, array<mixed>>
     */
    private static function responses(array $operation): array
    {
        $responses = [];
        $all = $operation['responses'] ?? [];
        foreach (is_array($all) ? $all : [] as $status => $response) {
            if (is_array($response)) {
                $responses[(int) $status] = self::resolve($response);
            }
        }

        return $responses;
    }

    /**
     * Follows a local `$ref`, so a referenced response's examples aren't
     * silently skipped.
     *
     * @param array<mixed> $node
     *
     * @return array<mixed>
     */
    private static function resolve(array $node): array
    {
        $ref = $node['$ref'] ?? null;
        if (!is_string($ref)) {
            return $node;
        }
        if (!str_starts_with($ref, '#/')) {
            throw new RuntimeException(sprintf('Unsupported $ref %s.', $ref));
        }

        $target = self::dig(self::document(), explode('/', substr($ref, 2)));
        if (!is_array($target)) {
            throw new RuntimeException(sprintf('Unresolvable $ref %s.', $ref));
        }

        return self::resolve($target);
    }

    /**
     * @param array<mixed> $operation
     */
    private static function operationId(array $operation): string
    {
        $id = $operation['operationId'] ?? null;

        return is_string($id) ? $id : throw new RuntimeException('Operation without an operationId.');
    }

    /**
     * @param array<mixed> $node
     * @param list<string> $path
     */
    public static function dig(array $node, array $path): mixed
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
