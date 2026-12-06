<?php

declare(strict_types=1);

namespace PayPossible\Tests\Resource;

use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\Http\JsonEncoder;
use PayPossible\PayPossible;
use PayPossible\Tests\Fixtures\Http;
use PayPossible\Tests\Fixtures\OperationCaller;
use PayPossible\Tests\Fixtures\RequestBuilder;
use PayPossible\Tests\Fixtures\SpecExamples;
use PayPossible\Tools\Generator\Operation;
use PayPossible\Tools\Generator\QueryWriter;
use PayPossible\Tools\Generator\Spec;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Every operation in the spec, called through its resource method: the
 * request must use the documented method and path, send the query for
 * lists, and send a JSON body exactly when the operation takes one.
 */
#[CoversNothing]
final class OperationsTest extends TestCase
{
    /**
     * @return iterable<string, array{Operation}>
     */
    public static function operations(): iterable
    {
        foreach (Spec::fromFile(dirname(__DIR__, 2) . '/spec/openapi.json')->operations() as $operation) {
            yield $operation->id => [$operation];
        }
    }

    /**
     * @return iterable<string, array{Operation}>
     */
    public static function operationsWithBody(): iterable
    {
        foreach (self::operations() as $name => [$operation]) {
            if ($operation->requestSchema !== null) {
                yield $name => [$operation];
            }
        }
    }

    #[DataProvider('operations')]
    public function testSendsTheDocumentedRequest(Operation $operation): void
    {
        $client = Http::mockClient();
        $client->addResponse(self::successResponse($operation));
        $arguments = [];

        $body = null;
        if ($operation->requestSchema !== null) {
            /** @var class-string $class */
            $class = 'PayPossible\\Request\\' . $operation->requestSchema;
            $body = RequestBuilder::minimal($class);
            $arguments['body'] = $body;
        }
        if ($operation->queryParams !== []) {
            /** @var class-string $queryClass */
            $queryClass = 'PayPossible\\Query\\' . QueryWriter::className($operation);
            $arguments['query'] = new $queryClass(pageSize: 10, count: true);
        }

        OperationCaller::call(self::paypossible($client), $operation->id, $arguments);

        $request = self::onlyRequest($client);
        self::assertSame($operation->method, $request->getMethod());
        self::assertSame((string) preg_replace('/\{\w+\}/', 'test-id', $operation->path), $request->getUri()->getPath());
        self::assertSame($operation->queryParams === [] ? '' : 'page_size=10&count=true', $request->getUri()->getQuery());
        self::assertSame('application/json', $request->getHeaderLine('Accept'));
        self::assertSame('Token test-token', $request->getHeaderLine('Authorization'));

        if ($body === null) {
            self::assertFalse($request->hasHeader('Content-Type'));
            self::assertSame('', (string) $request->getBody());
        } else {
            self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
            self::assertSame(JsonEncoder::encode($body), (string) $request->getBody());
        }
    }

    #[DataProvider('operationsWithBody')]
    public function testSendsAnArrayBodyAsIs(Operation $operation): void
    {
        $client = Http::mockClient();
        $client->addResponse(self::successResponse($operation));

        OperationCaller::call(self::paypossible($client), $operation->id, ['body' => ['field_newer_than_the_sdk' => [1, 2]]]);

        self::assertSame('{"field_newer_than_the_sdk":[1,2]}', (string) self::onlyRequest($client)->getBody());
    }

    private static function successResponse(Operation $operation): ResponseInterface
    {
        foreach ($operation->responses as $status => $schema) {
            return $schema === null
                ? Http::raw($status)
                : Http::json($status, SpecExamples::response($operation->id, $status));
        }

        self::fail(sprintf('%s has no success response.', $operation->id));
    }

    private static function onlyRequest(MockClient $client): RequestInterface
    {
        $requests = $client->getRequests();
        self::assertCount(1, $requests);

        return $requests[0];
    }

    private static function paypossible(MockClient $client): PayPossible
    {
        $factory = new Psr17Factory();

        return new PayPossible(new TokenAuth('test-token'), new ClientOptions(Http::BASE_URI, $client, $factory, $factory));
    }
}
