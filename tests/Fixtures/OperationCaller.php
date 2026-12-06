<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

use PayPossible\PayPossible;
use ReflectionMethod;
use ReflectionProperty;
use RuntimeException;

/**
 * Calls the resource method for an operationId, as named in
 * tools/Generator/operations.php.
 */
final class OperationCaller
{
    /** @var array<string, array{string, string}>|null */
    private static ?array $names = null;

    /**
     * @param array<string, mixed> $arguments by parameter name; path parameters not given get $pathValue
     */
    public static function call(PayPossible $paypossible, string $operationId, array $arguments = [], string $pathValue = 'test-id'): mixed
    {
        [$resourceName, $methodName] = self::names()[$operationId]
            ?? throw new RuntimeException(sprintf('Unknown operation %s.', $operationId));

        $resource = (new ReflectionProperty(PayPossible::class, $resourceName))->getValue($paypossible);
        if (!is_object($resource)) {
            throw new RuntimeException(sprintf('PayPossible::$%s is not a resource.', $resourceName));
        }
        $method = new ReflectionMethod($resource, $methodName);

        $values = [];
        foreach ($method->getParameters() as $parameter) {
            $name = $parameter->getName();
            $values[] = match (true) {
                array_key_exists($name, $arguments) => $arguments[$name],
                $name === 'body' => [],
                $name === 'query' => null,
                default => $pathValue,
            };
        }

        return $method->invokeArgs($resource, $values);
    }

    /**
     * @return array<string, array{string, string}>
     */
    private static function names(): array
    {
        if (self::$names === null) {
            /** @var array<string, array{string, string}> $names */
            $names = require dirname(__DIR__, 2) . '/tools/Generator/operations.php';
            self::$names = $names;
        }

        return self::$names;
    }
}
