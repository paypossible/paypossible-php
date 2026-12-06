<?php

declare(strict_types=1);

namespace PayPossible\Tests\Http;

use Http\Client\Exception\NetworkException;
use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use PayPossible\Auth\Credentials;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\RateLimitedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TransportException;
use PayPossible\Http\Transport;
use PayPossible\Tests\Fixtures\FakeClock;
use PayPossible\Tests\Fixtures\Http;
use PayPossible\Tests\Fixtures\StubRefreshableCredentials;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

#[CoversClass(Transport::class)]
#[CoversClass(ClientOptions::class)]
final class TransportRetryTest extends TestCase
{
    private MockClient $client;

    private FakeClock $clock;

    protected function setUp(): void
    {
        $this->client = Http::mockClient();
        $this->clock = new FakeClock();
    }

    public function testRetriesAreOffByDefault(): void
    {
        $this->client->addResponse(self::throttled('1'));

        try {
            $this->transport(maxRetries: 0)->request('GET', '/api/v2/leads');
            self::fail('Expected RateLimitedException.');
        } catch (RateLimitedException) {
            self::assertCount(1, $this->client->getRequests());
            self::assertSame([], $this->clock->sleeps);
        }
    }

    public function testRateLimitedRequestWaitsRetryAfterThenSucceeds(): void
    {
        $this->client->addResponse(self::throttled('2'));
        $this->client->addResponse(Http::json(200, ['ok' => true]));

        $response = $this->transport()->request('GET', '/api/v2/leads');

        self::assertSame(['ok' => true], $response->data);
        self::assertSame([2.0], $this->clock->sleeps);
    }

    public function testRateLimitedRequestWithoutRetryAfterBacksOff(): void
    {
        $this->client->addResponse(self::throttled(null));
        $this->client->addResponse(self::throttled(null));
        $this->client->addResponse(Http::json(200, []));

        $this->transport()->request('GET', '/api/v2/leads');

        self::assertSame([0.5, 1.0], $this->clock->sleeps);
    }

    public function testRateLimitedPostIsRetriedWithItsBody(): void
    {
        $this->client->addResponse(self::throttled('1'));
        $this->client->addResponse(Http::json(201, ['token' => 'eyJ']));

        $this->transport()->request('POST', '/api/v2/token', body: ['username' => 'ann', 'password' => 'pw']);

        $requests = $this->client->getRequests();
        self::assertCount(2, $requests);
        self::assertSame('{"username":"ann","password":"pw"}', (string) $requests[1]->getBody());
    }

    public function testRetryAfterLongerThanTheCapFailsWithoutWaiting(): void
    {
        $this->client->addResponse(self::throttled('3600'));

        try {
            $this->transport(maxRetryDelay: 60.0)->request('GET', '/api/v2/leads');
            self::fail('Expected RateLimitedException.');
        } catch (RateLimitedException $e) {
            self::assertSame(3600, $e->retryAfter($this->clock->now()));
            self::assertSame([], $this->clock->sleeps);
        }
    }

    public function testGivesUpAfterMaxRetries(): void
    {
        $this->client->addResponse(self::throttled('1'));
        $this->client->addResponse(self::throttled('1'));
        $this->client->addResponse(self::throttled('1'));

        $this->expectException(RateLimitedException::class);

        try {
            $this->transport(maxRetries: 2)->request('GET', '/api/v2/leads');
        } finally {
            self::assertCount(3, $this->client->getRequests());
        }
    }

    public function testServerErrorOnGetIsRetriedWithExponentialBackoff(): void
    {
        $this->client->addResponse(Http::json(503, ['detail' => 'Unavailable.', 'code' => 'server_error']));
        $this->client->addResponse(Http::json(500, ['detail' => 'Oops.', 'code' => 'server_error']));
        $this->client->addResponse(Http::json(200, []));

        $this->transport(maxRetries: 3)->request('GET', '/api/v2/leads');

        self::assertSame([0.5, 1.0], $this->clock->sleeps);
    }

    public function testServerErrorOnPostIsNotRetried(): void
    {
        $this->client->addResponse(Http::json(500, ['detail' => 'Oops.', 'code' => 'server_error']));

        $this->expectException(ServerException::class);

        try {
            $this->transport()->request('POST', '/api/v2/orders/abc/approve', body: []);
        } finally {
            self::assertCount(1, $this->client->getRequests());
        }
    }

    public function testNetworkErrorOnGetIsRetried(): void
    {
        $this->client->addException(new NetworkException('Connection reset', Http::request()));
        $this->client->addResponse(Http::json(200, []));

        $this->transport()->request('GET', '/api/v2/leads');

        self::assertCount(2, $this->client->getRequests());
        self::assertSame([0.5], $this->clock->sleeps);
    }

    public function testNetworkErrorSurfacesWhenRetriesRunOut(): void
    {
        $this->client->addException(new NetworkException('Down', Http::request()));
        $this->client->addException(new NetworkException('Down', Http::request()));

        $this->expectException(TransportException::class);

        $this->transport(maxRetries: 1)->request('DELETE', '/api/v2/orders/abc');
    }

    public function testNetworkErrorOnPatchIsNotRetried(): void
    {
        $this->client->addException(new NetworkException('Down', Http::request()));

        $this->expectException(TransportException::class);

        try {
            $this->transport()->request('PATCH', '/api/v2/leads/abc', body: ['amount' => 1]);
        } finally {
            self::assertCount(1, $this->client->getRequests());
        }
    }

    public function testBackoffIsCapped(): void
    {
        for ($i = 0; $i < 6; ++$i) {
            $this->client->addResponse(Http::json(502, []));
        }
        $this->client->addResponse(Http::json(200, []));

        $this->transport(maxRetries: 6)->request('GET', '/api/v2/leads');

        self::assertSame([0.5, 1.0, 2.0, 4.0, 8.0, 8.0], $this->clock->sleeps);
    }

    public function testExpiredCredentialsAreRefreshedOnceAndTheRequestResent(): void
    {
        $credentials = new StubRefreshableCredentials(['old', 'new'], refreshSucceeds: true);
        $this->client->addResponse(self::authenticationFailed());
        $this->client->addResponse(Http::json(200, ['ok' => true]));

        $this->transport(credentials: $credentials)->request('PATCH', '/api/v2/leads/abc', body: ['amount' => 1]);

        $requests = $this->client->getRequests();
        self::assertSame(1, $credentials->refreshes);
        self::assertSame('Bearer old', $requests[0]->getHeaderLine('Authorization'));
        self::assertSame('Bearer new', $requests[1]->getHeaderLine('Authorization'));
        self::assertSame('{"amount":1}', (string) $requests[1]->getBody());
    }

    public function testFailedRefreshSurfacesTheOriginal401(): void
    {
        $credentials = new StubRefreshableCredentials(['old'], refreshSucceeds: false);
        $this->client->addResponse(self::authenticationFailed());

        try {
            $this->transport(credentials: $credentials)->request('GET', '/api/v2/users/me');
            self::fail('Expected AuthenticationException.');
        } catch (AuthenticationException $e) {
            self::assertSame('authentication_failed', $e->errorCode);
            self::assertCount(1, $this->client->getRequests());
        }
    }

    public function testRefreshIsTriedOnlyOnce(): void
    {
        $credentials = new StubRefreshableCredentials(['old', 'new', 'newer'], refreshSucceeds: true);
        $this->client->addResponse(self::authenticationFailed());
        $this->client->addResponse(self::authenticationFailed());

        $this->expectException(AuthenticationException::class);

        try {
            $this->transport(credentials: $credentials)->request('GET', '/api/v2/users/me');
        } finally {
            self::assertSame(1, $credentials->refreshes);
        }
    }

    public function testMissingCredentialsAreNotRefreshed(): void
    {
        $credentials = new StubRefreshableCredentials(['old'], refreshSucceeds: true);
        $this->client->addResponse(Http::json(401, ['detail' => 'Authentication credentials were not provided.', 'code' => 'not_authenticated']));

        $this->expectException(AuthenticationException::class);

        try {
            $this->transport(credentials: $credentials)->request('GET', '/api/v2/users/me');
        } finally {
            self::assertSame(0, $credentials->refreshes);
        }
    }

    public function testApiTokensAreNotRetriedAfter401(): void
    {
        $this->client->addResponse(self::authenticationFailed());

        $this->expectException(AuthenticationException::class);

        try {
            $this->transport(credentials: new TokenAuth('abc'))->request('GET', '/api/v2/users/me');
        } finally {
            self::assertCount(1, $this->client->getRequests());
        }
    }

    public function testExposesClockAndSleeper(): void
    {
        $transport = $this->transport();

        self::assertSame($this->clock, $transport->clock());
        self::assertSame($this->clock, $transport->sleeper());
    }

    private function transport(int $maxRetries = 2, float $maxRetryDelay = 60.0, Credentials $credentials = new TokenAuth('t')): Transport
    {
        $factory = new Psr17Factory();

        return new Transport($credentials, new ClientOptions(
            Http::BASE_URI,
            $this->client,
            $factory,
            $factory,
            maxRetries: $maxRetries,
            maxRetryDelay: $maxRetryDelay,
            clock: $this->clock,
            sleeper: $this->clock,
        ));
    }

    private static function throttled(?string $retryAfter): ResponseInterface
    {
        return Http::json(429, ['detail' => 'Request was throttled.', 'code' => 'throttled'], $retryAfter === null ? [] : ['Retry-After' => $retryAfter]);
    }

    private static function authenticationFailed(): ResponseInterface
    {
        return Http::json(401, ['detail' => 'Token has expired.', 'code' => 'authentication_failed']);
    }
}
