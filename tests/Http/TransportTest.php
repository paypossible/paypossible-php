<?php

declare(strict_types=1);

namespace PayPossible\Tests\Http;

use Http\Client\Exception\NetworkException;
use InvalidArgumentException;
use PayPossible\Auth\Anonymous;
use PayPossible\Exception\NotFoundException;
use PayPossible\Exception\TransportException;
use PayPossible\Exception\UnexpectedResponseException;
use PayPossible\Http\ApiResponse;
use PayPossible\Http\Transport;
use PayPossible\Support\Omit;
use PayPossible\Tests\Fixtures\Http;
use PayPossible\Version;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

#[CoversClass(Transport::class)]
#[CoversClass(ApiResponse::class)]
#[CoversClass(TransportException::class)]
final class TransportTest extends TestCase
{
    public function testSendsGetWithQueryAndStandardHeaders(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, ['results' => []]));

        Http::transport($client)->request('GET', '/api/v2/leads', ['status' => ['sent', 'approved'], 'count' => true]);

        $request = self::lastRequest($client);
        self::assertSame('GET', $request->getMethod());
        self::assertSame('https://api.test/api/v2/leads?status=sent&status=approved&count=true', (string) $request->getUri());
        self::assertSame('application/json', $request->getHeaderLine('Accept'));
        self::assertSame('Token test-token', $request->getHeaderLine('Authorization'));
        self::assertSame(sprintf('paypossible-php/%s PHP/%s', Version::SDK, PHP_VERSION), $request->getHeaderLine('User-Agent'));
        self::assertFalse($request->hasHeader('Content-Type'));
        self::assertSame('', (string) $request->getBody());
    }

    public function testSendsJsonBody(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, ['id' => 'abc']));

        Http::transport($client)->request('PATCH', '/api/v2/leads/abc', body: ['callback_url' => null, 'amount' => Omit::Value]);

        $request = self::lastRequest($client);
        self::assertSame('PATCH', $request->getMethod());
        self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
        self::assertSame('{"callback_url":null}', (string) $request->getBody());
    }

    public function testEmptyBodyIsSentAsObject(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(202, ['id' => 'abc']));

        Http::transport($client)->request('POST', '/api/v2/orders/abc/approve', body: []);

        self::assertSame('{}', (string) self::lastRequest($client)->getBody());
    }

    public function testUserAgentIncludesApplicationSuffix(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, []));

        Http::transport($client, userAgent: 'acme-shop/2.1')->request('GET', '/api/v2/users/me');

        self::assertStringEndsWith(' acme-shop/2.1', self::lastRequest($client)->getHeaderLine('User-Agent'));
    }

    public function testAnonymousRequestHasNoAuthorization(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, []));

        Http::transport($client, new Anonymous())->request('GET', '/api/v2/products');

        self::assertFalse(self::lastRequest($client)->hasHeader('Authorization'));
    }

    public function testDecodesJsonResponse(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(201, ['token' => 'eyJ...']));

        $response = Http::transport($client)->request('POST', '/api/v2/token', body: ['username' => 'a', 'password' => 'b']);

        self::assertSame(201, $response->statusCode());
        self::assertSame(['token' => 'eyJ...'], $response->data);
        self::assertSame(['token' => 'eyJ...'], $response->object());
        self::assertSame('application/json', $response->header('Content-Type'));
        self::assertNull($response->header('X-Missing'));
    }

    public function testEmptyResponseBodyGivesNull(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::raw(204));

        $response = Http::transport($client)->request('DELETE', '/api/v2/orders/abc');

        self::assertSame(204, $response->statusCode());
        self::assertNull($response->data);
    }

    public function testObjectRejectsNonObjectBody(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, ['a', 'b']));
        $response = Http::transport($client)->request('GET', '/api/v2/users/timezones');

        $this->expectException(UnexpectedResponseException::class);

        $response->object();
    }

    public function testObjectsReturnsListOfObjects(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, [['name' => 'UTC'], ['name' => 'America/Chicago']]));

        $response = Http::transport($client)->request('GET', '/api/v2/users/timezones');

        self::assertSame([['name' => 'UTC'], ['name' => 'America/Chicago']], $response->objects());
    }

    public function testObjectsRejectsNonList(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, ['name' => 'UTC']));
        $response = Http::transport($client)->request('GET', '/api/v2/users/timezones');

        $this->expectException(UnexpectedResponseException::class);

        $response->objects();
    }

    public function testObjectsRejectsScalarItems(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, ['UTC']));
        $response = Http::transport($client)->request('GET', '/api/v2/users/timezones');

        $this->expectException(UnexpectedResponseException::class);

        $response->objects();
    }

    public function testInvalidJsonSuccessThrows(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::raw(200, '<html>maintenance</html>'));

        $this->expectException(UnexpectedResponseException::class);

        Http::transport($client)->request('GET', '/api/v2/leads');
    }

    public function testErrorStatusThrowsMappedException(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(404, ['detail' => 'Not found.', 'code' => 'not_found']));

        try {
            Http::transport($client)->request('GET', '/api/v2/leads/missing');
            self::fail('Expected NotFoundException.');
        } catch (NotFoundException $e) {
            self::assertSame('not_found', $e->errorCode);
            self::assertSame('/api/v2/leads/missing', $e->request->getUri()->getPath());
            self::assertSame('Token test-token', $e->request->getHeaderLine('Authorization'));
        }
    }

    public function testRedirectThrows(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::raw(302, '', ['Location' => 'https://elsewhere.test/']));

        $this->expectException(UnexpectedResponseException::class);

        Http::transport($client)->request('GET', '/api/v2/leads');
    }

    public function testNetworkFailureThrowsTransportException(): void
    {
        $client = Http::mockClient();
        $client->addException(new NetworkException('Connection refused', Http::request()));

        try {
            Http::transport($client)->request('GET', '/api/v2/leads');
            self::fail('Expected TransportException.');
        } catch (TransportException $e) {
            self::assertInstanceOf(NetworkException::class, $e->getPrevious());
            self::assertStringContainsString('Connection refused', $e->getMessage());
        }
    }

    public function testRejectsRelativePath(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Http::transport(Http::mockClient())->request('GET', 'api/v2/leads');
    }

    public function testGetAbsoluteFollowsApiUrl(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, ['results' => []]));

        Http::transport($client)->getAbsolute('https://api.test:443/api/v2/leads?cursor=cD0y');

        // The default port is equivalent to the base URI's; PSR-7 drops it.
        self::assertSame('https://api.test/api/v2/leads?cursor=cD0y', (string) self::lastRequest($client)->getUri());
        self::assertSame('Token test-token', self::lastRequest($client)->getHeaderLine('Authorization'));
    }

    public function testGetAbsoluteRefusesOtherHosts(): void
    {
        $client = Http::mockClient();

        foreach (['https://evil.test/api/v2/leads', 'http://api.test/api/v2/leads', 'https://api.test:8443/x', 'https://u:p@api.test/x', '/api/v2/leads'] as $url) {
            try {
                Http::transport($client)->getAbsolute($url);
                self::fail(sprintf('Expected "%s" to be refused.', $url));
            } catch (UnexpectedResponseException) {
                // expected
            }
        }

        self::assertSame([], $client->getRequests());
    }

    private static function lastRequest(\Http\Mock\Client $client): RequestInterface
    {
        $request = $client->getLastRequest();
        self::assertInstanceOf(RequestInterface::class, $request);

        return $request;
    }
}
