<?php

declare(strict_types=1);

namespace PayPossible\Tests\Conformance;

use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\PayPossible;
use PayPossible\Support\Created;
use PayPossible\Support\Paginator;
use PayPossible\Tests\Fixtures\Http;
use PayPossible\Tests\Fixtures\ModelInspector;
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use ReflectionMethod;
use ReflectionProperty;

/**
 * Every success response documented in the spec, sent through the matching
 * resource method: the call must hit the documented route, and the result
 * must hold every field and enum value the example has.
 */
#[CoversNothing]
final class ResponseExamplesTest extends TestCase
{
    private const string ID = 'test-id';

    /**
     * @param array<mixed> $example
     */
    #[DataProviderExternal(SpecExamples::class, 'successExamples')]
    public function testExampleHydratesThroughItsResourceMethod(string $operationId, string $method, string $path, int $status, array $example): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json($status, $example));

        $result = self::call(self::paypossible($client), $operationId);

        $request = $client->getLastRequest();
        self::assertInstanceOf(RequestInterface::class, $request);
        self::assertSame($method, $request->getMethod());
        self::assertSame((string) preg_replace('/\{\w+\}/', self::ID, $path), $request->getUri()->getPath());

        self::assertSame([], ModelInspector::problems(self::unwrap($result)));
    }

    private static function call(PayPossible $paypossible, string $operationId): mixed
    {
        /** @var array<string, array{string, string}> $names */
        $names = require dirname(__DIR__, 2) . '/tools/Generator/operations.php';
        [$resourceName, $methodName] = $names[$operationId];

        $resource = (new ReflectionProperty(PayPossible::class, $resourceName))->getValue($paypossible);
        self::assertIsObject($resource);
        $method = new ReflectionMethod($resource, $methodName);

        $arguments = [];
        foreach ($method->getParameters() as $parameter) {
            $arguments[] = match ($parameter->getName()) {
                'body' => [],
                'query' => null,
                default => self::ID,
            };
        }

        return $method->invokeArgs($resource, $arguments);
    }

    private static function unwrap(mixed $result): mixed
    {
        return match (true) {
            $result instanceof Paginator => $result->firstPage()->results,
            $result instanceof Created => $result->value,
            default => $result,
        };
    }

    private static function paypossible(MockClient $client): PayPossible
    {
        $factory = new Psr17Factory();

        return new PayPossible(new TokenAuth('test-token'), new ClientOptions(httpClient: $client, requestFactory: $factory, streamFactory: $factory));
    }
}
