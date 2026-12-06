<?php

declare(strict_types=1);

namespace PayPossible\Tests\Auth;

use Http\Mock\Client as MockClient;
use InvalidArgumentException;
use Nyholm\Psr7\Factory\Psr17Factory;
use PayPossible\Auth\JwtAuth;
use PayPossible\ClientOptions;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Transport;
use PayPossible\Tests\Fixtures\FakeClock;
use PayPossible\Tests\Fixtures\Http;
use PayPossible\Tests\Fixtures\Jwt;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

#[CoversClass(JwtAuth::class)]
final class JwtAuthTest extends TestCase
{
    private MockClient $client;

    private FakeClock $clock;

    private ClientOptions $options;

    protected function setUp(): void
    {
        $this->client = Http::mockClient();
        $this->clock = new FakeClock();
        $factory = new Psr17Factory();
        $this->options = new ClientOptions(Http::BASE_URI, $this->client, $factory, $factory, clock: $this->clock, sleeper: $this->clock);
    }

    public function testSendsJwtAuthorizationHeader(): void
    {
        $token = $this->freshToken();

        $request = (new JwtAuth($token, $this->options))->authenticate(Http::request());

        self::assertSame(['JWT ' . $token], $request->getHeader('Authorization'));
        self::assertSame([], $this->client->getRequests());
    }

    public function testRefreshesShortlyBeforeExpiry(): void
    {
        $old = Jwt::expiringAt($this->clock->timestamp() + 240, $this->clock->timestamp() - 3360);
        $new = $this->freshToken();
        $this->client->addResponse(Http::json(201, ['token' => $new]));
        $stored = [];

        $auth = new JwtAuth($old, $this->options, onRefresh: static function (string $token) use (&$stored): void {
            $stored[] = $token;
        });
        $request = $auth->authenticate(Http::request());

        $refresh = $this->onlyRequest();
        self::assertSame('POST', $refresh->getMethod());
        self::assertSame('/api/v2/token/refresh', $refresh->getUri()->getPath());
        self::assertSame(json_encode(['token' => $old]), (string) $refresh->getBody());
        self::assertFalse($refresh->hasHeader('Authorization'));
        self::assertSame('JWT ' . $new, $request->getHeaderLine('Authorization'));
        self::assertSame($new, $auth->token());
        self::assertSame([$new], $stored);
    }

    public function testDoesNotRefreshWhileFresh(): void
    {
        $auth = new JwtAuth($this->freshToken(), $this->options);

        $auth->authenticate(Http::request());
        $this->clock->advance(3000);
        $auth->authenticate(Http::request());

        self::assertSame([], $this->client->getRequests());
    }

    public function testDoesNotRefreshAfterTheSevenDayWindow(): void
    {
        $loggedIn = $this->clock->timestamp() - JwtAuth::REFRESH_WINDOW - 1;
        $auth = new JwtAuth(Jwt::expiringAt($this->clock->timestamp() + 60, $loggedIn), $this->options);

        $auth->authenticate(Http::request());

        self::assertSame([], $this->client->getRequests());
        self::assertFalse($auth->refresh());
    }

    public function testRejectedRefreshKeepsTheTokenAndIsNotRetried(): void
    {
        $old = Jwt::expiringAt($this->clock->timestamp() + 60, $this->clock->timestamp() - 3540);
        $this->client->addResponse(Http::json(400, ['token' => [['code' => 'refresh_expired', 'message' => 'Refresh has expired.']]]));
        $auth = new JwtAuth($old, $this->options);

        $first = $auth->authenticate(Http::request());
        $auth->authenticate(Http::request());

        self::assertSame('JWT ' . $old, $first->getHeaderLine('Authorization'));
        self::assertCount(1, $this->client->getRequests());
        $error = $auth->lastRefreshError();
        self::assertInstanceOf(ValidationException::class, $error);
        self::assertTrue($error->errors()->hasCode('refresh_expired', 'token'));
        self::assertFalse($auth->refresh());
    }

    public function testTokenWithoutExpiryIsOnlyRefreshedWhenTheApiRejectsIt(): void
    {
        $this->client->addResponse(Http::json(201, ['token' => 'renewed']));
        $auth = new JwtAuth('opaque-token', $this->options);

        $auth->authenticate(Http::request());
        self::assertSame([], $this->client->getRequests());

        self::assertTrue($auth->refresh());
        self::assertSame('renewed', $auth->token());
    }

    public function testExpiredTokenIsRefreshedAndTheRequestResent(): void
    {
        $old = $this->freshToken();
        $new = $this->freshToken('bob');
        $this->client->addResponse(Http::json(401, ['detail' => 'Token has expired.', 'code' => 'authentication_failed']));
        $this->client->addResponse(Http::json(201, ['token' => $new]));
        $this->client->addResponse(Http::json(200, ['id' => 't1', 'state' => 'queued', 'progress' => null]));
        $auth = new JwtAuth($old, $this->options);

        (new Transport($auth, $this->options))->request('GET', '/api/v2/tasks/t1');

        $requests = $this->client->getRequests();
        self::assertCount(3, $requests);
        self::assertSame('JWT ' . $old, $requests[0]->getHeaderLine('Authorization'));
        self::assertSame('/api/v2/token/refresh', $requests[1]->getUri()->getPath());
        self::assertSame('JWT ' . $new, $requests[2]->getHeaderLine('Authorization'));
    }

    public function testLoginSendsCredentialsAnonymously(): void
    {
        $token = $this->freshToken();
        $this->client->addResponse(Http::json(201, ['token' => $token]));

        $auth = JwtAuth::login('ann@example.com', 'pw', $this->options);

        $request = $this->onlyRequest();
        self::assertSame('/api/v2/token', $request->getUri()->getPath());
        self::assertSame('{"username":"ann@example.com","password":"pw"}', (string) $request->getBody());
        self::assertFalse($request->hasHeader('Authorization'));
        self::assertSame($token, $auth->token());
    }

    public function testFailedLoginSurfacesTheApiError(): void
    {
        $this->client->addResponse(Http::json(400, ['non_field_errors' => [['code' => 'invalid_credentials', 'message' => 'Unable to log in with provided credentials.']]]));

        try {
            JwtAuth::login('ann@example.com', 'wrong', $this->options);
            self::fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            self::assertTrue($e->errors()->hasCode('invalid_credentials'));
        }
    }

    public function testFromOtpVerifiesThePasscodeAnonymously(): void
    {
        $token = $this->freshToken();
        $this->client->addResponse(Http::json(201, ['token' => $token]));

        $auth = JwtAuth::fromOtp('otp-1', '123456', $this->options);

        $request = $this->onlyRequest();
        self::assertSame('/api/v2/otp/otp-1/verify', $request->getUri()->getPath());
        self::assertSame('{"code":"123456"}', (string) $request->getBody());
        self::assertFalse($request->hasHeader('Authorization'));
        self::assertSame($token, $auth->token());
    }

    public function testRejectedRefreshAfterA401SurfacesThe401(): void
    {
        $this->client->addResponse(Http::json(401, ['detail' => 'Token has expired.', 'code' => 'authentication_failed']));
        $this->client->addResponse(Http::json(400, ['token' => [['code' => 'token_expired', 'message' => 'Token has expired.']]]));
        $auth = new JwtAuth($this->freshToken(), $this->options);

        $this->expectException(AuthenticationException::class);

        (new Transport($auth, $this->options))->request('GET', '/api/v2/users/me');
    }

    public function testRejectsMalformedToken(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new JwtAuth("abc\r\nX-Evil: 1", $this->options);
    }

    public function testDebugOutputHidesTheToken(): void
    {
        $token = $this->freshToken();

        self::assertStringNotContainsString($token, print_r(new JwtAuth($token, $this->options), true));
    }

    private function freshToken(string $user = 'ann'): string
    {
        return Jwt::expiringAt($this->clock->timestamp() + 3600, $this->clock->timestamp(), $user);
    }

    private function onlyRequest(): RequestInterface
    {
        $requests = $this->client->getRequests();
        self::assertCount(1, $requests);

        return $requests[0];
    }
}
