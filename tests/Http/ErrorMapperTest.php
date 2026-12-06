<?php

declare(strict_types=1);

namespace PayPossible\Tests\Http;

use DateTimeImmutable;
use PayPossible\Enum\ErrorCode;
use PayPossible\Exception\AccountLockedException;
use PayPossible\Exception\ApiException;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\BadRequestException;
use PayPossible\Exception\MethodNotAllowedException;
use PayPossible\Exception\NotFoundException;
use PayPossible\Exception\PermissionDeniedException;
use PayPossible\Exception\RateLimitedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Exception\TransitionNotAllowedException;
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\ErrorMapper;
use PayPossible\Tests\Fixtures\Http;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ErrorMapper::class)]
#[CoversClass(ApiException::class)]
#[CoversClass(ValidationException::class)]
#[CoversClass(MethodNotAllowedException::class)]
#[CoversClass(RateLimitedException::class)]
final class ErrorMapperTest extends TestCase
{
    /**
     * Bodies from the API's documented examples.
     *
     * @return iterable<string, array{int, string, string, class-string<ApiException>}>
     */
    public static function errorResponses(): iterable
    {
        yield 'parse_error' => [400, 'parse_error', 'Malformed request body. Send valid JSON.', BadRequestException::class];
        yield 'loan_declined' => [400, 'loan_declined', 'The loan was declined.', BadRequestException::class];
        yield 'loan_locked' => [400, 'loan_locked', 'The loan is locked.', BadRequestException::class];
        yield 'not_authenticated' => [401, 'not_authenticated', 'Authentication credentials were not provided.', AuthenticationException::class];
        yield 'authentication_failed' => [401, 'authentication_failed', 'Incorrect authentication credentials.', AuthenticationException::class];
        yield 'account_locked' => [403, 'account_locked', 'Account locked.', AccountLockedException::class];
        yield 'token_blacklisted' => [403, 'token_blacklisted', 'Token is blacklisted.', TokenBlacklistedException::class];
        yield 'transition_not_allowed' => [403, 'transition_not_allowed', 'Not allowed.', TransitionNotAllowedException::class];
        yield 'permission_denied' => [403, 'permission_denied', 'You do not have permission.', PermissionDeniedException::class];
        yield 'csrf_failed' => [403, 'csrf_failed', 'CSRF Failed.', PermissionDeniedException::class];
        yield 'not_found' => [404, 'not_found', 'Not found.', NotFoundException::class];
        yield 'as_low_as_unavailable' => [404, 'as_low_as_unavailable', 'No estimate.', NotFoundException::class];
        yield 'method_not_allowed' => [405, 'method_not_allowed', 'Method "DELETE" not allowed.', MethodNotAllowedException::class];
        yield 'unsupported_media_type' => [415, 'unsupported_media_type', 'Unsupported media type.', UnsupportedMediaTypeException::class];
        yield 'throttled' => [429, 'throttled', 'Request was throttled.', RateLimitedException::class];
        yield 'server_error' => [500, 'server_error', 'A server error occurred.', ServerException::class];
        yield 'unknown status' => [418, 'teapot', 'I am a teapot.', ApiException::class];
    }

    /**
     * @param class-string<ApiException> $expectedClass
     */
    #[DataProvider('errorResponses')]
    public function testMapsStatusAndCodeToException(int $status, string $code, string $detail, string $expectedClass): void
    {
        $exception = ErrorMapper::fromResponse(
            Http::request(),
            Http::json($status, ['detail' => $detail, 'code' => $code]),
            ['detail' => $detail, 'code' => $code],
        );

        self::assertSame($expectedClass, $exception::class);
        self::assertSame($code, $exception->errorCode);
        self::assertSame($detail, $exception->detail);
        self::assertSame($status, $exception->statusCode());
        self::assertSame($status, $exception->getCode());
    }

    /**
     * @param class-string<ApiException> $expectedClass
     */
    #[DataProvider('errorResponses')]
    public function testExceptionClassForStatusAndCode(int $status, string $code, string $detail, string $expectedClass): void
    {
        self::assertSame($expectedClass, ErrorMapper::exceptionClass($status, $code));
    }

    public function testExceptionClassWithoutACode(): void
    {
        self::assertSame(PermissionDeniedException::class, ErrorMapper::exceptionClass(403, null));
    }

    public function testMessageNamesRequestStatusCodeAndDetail(): void
    {
        $exception = ErrorMapper::fromResponse(
            Http::request('GET', '/api/v2/leads/abc'),
            Http::json(404, []),
            ['detail' => 'Not found.', 'code' => 'not_found'],
        );

        self::assertSame('GET /api/v2/leads/abc returned 404 not_found: Not found.', $exception->getMessage());
    }

    public function testFieldErrorBodyBecomesValidationException(): void
    {
        $body = ['personal' => [['code' => 'required', 'message' => 'This field is required.']]];

        $exception = ErrorMapper::fromResponse(Http::request('POST'), Http::json(400, $body), $body);

        self::assertInstanceOf(ValidationException::class, $exception);
        self::assertNull($exception->errorCode);
        self::assertSame('required', $exception->errors()->get('personal')[0]->code);
        self::assertSame('Invalid input (personal: required).', $exception->detail);
    }

    public function testUnknownCodeIsKept(): void
    {
        $exception = ErrorMapper::fromResponse(
            Http::request(),
            Http::json(403, []),
            ['detail' => 'Something new.', 'code' => 'brand_new_code'],
        );

        self::assertSame(PermissionDeniedException::class, $exception::class);
        self::assertSame('brand_new_code', $exception->errorCode);
    }

    public function testIsMatchesEnumOrStringCodes(): void
    {
        $exception = ErrorMapper::fromResponse(
            Http::request('POST', '/api/v2/loans/abc/create-order'),
            Http::json(400, []),
            ['detail' => 'The loan was declined.', 'code' => 'loan_declined'],
        );

        self::assertTrue($exception->is(ErrorCode::LoanDeclined));
        self::assertTrue($exception->is(ErrorCode::LoanLocked, 'loan_declined'));
        self::assertFalse($exception->is(ErrorCode::LoanLocked));
        self::assertSame(ErrorCode::LoanDeclined, $exception->knownErrorCode());
    }

    public function testKnownErrorCodeIsNullForUnknownOrMissingCodes(): void
    {
        $unknown = ErrorMapper::fromResponse(Http::request(), Http::json(403, []), ['detail' => 'New.', 'code' => 'brand_new_code']);
        $missing = ErrorMapper::fromResponse(Http::request(), Http::raw(502), null);

        self::assertNull($unknown->knownErrorCode());
        self::assertTrue($unknown->is('brand_new_code'));
        self::assertNull($missing->knownErrorCode());
        self::assertFalse($missing->is(ErrorCode::ServerError));
    }

    public function testNonJsonErrorUsesReasonPhrase(): void
    {
        $exception = ErrorMapper::fromResponse(
            Http::request(),
            Http::raw(502, '<html>Bad Gateway</html>', [], 'Bad Gateway'),
            null,
        );

        self::assertInstanceOf(ServerException::class, $exception);
        self::assertNull($exception->errorCode);
        self::assertSame('Bad Gateway', $exception->detail);
    }

    public function testAllowHeaderListsSupportedMethods(): void
    {
        $exception = ErrorMapper::fromResponse(
            Http::request('DELETE'),
            Http::json(405, [], ['Allow' => 'GET, post,  PATCH']),
            ['detail' => 'Method "DELETE" not allowed.', 'code' => 'method_not_allowed'],
        );

        self::assertInstanceOf(MethodNotAllowedException::class, $exception);
        self::assertSame(['GET', 'POST', 'PATCH'], $exception->allowedMethods());
    }

    public function testRetryAfterInSeconds(): void
    {
        self::assertSame(30, self::throttled('30')->retryAfter());
    }

    public function testRetryAfterAsHttpDate(): void
    {
        $now = new DateTimeImmutable('2026-12-05T12:00:00+00:00');

        self::assertSame(90, self::throttled('Sat, 05 Dec 2026 12:01:30 GMT')->retryAfter($now));
    }

    public function testRetryAfterHttpDateIgnoresTheDefaultTimezone(): void
    {
        $default = date_default_timezone_get();
        date_default_timezone_set('America/Chicago');

        try {
            $now = new DateTimeImmutable('2026-12-05T12:00:00+00:00');

            self::assertSame(90, self::throttled('Sat, 05 Dec 2026 12:01:30 GMT')->retryAfter($now));
        } finally {
            date_default_timezone_set($default);
        }
    }

    public function testRetryAfterInThePastIsZero(): void
    {
        $now = new DateTimeImmutable('2026-12-05T12:00:00+00:00');

        self::assertSame(0, self::throttled('Sat, 05 Dec 2026 11:00:00 GMT')->retryAfter($now));
    }

    public function testRetryAfterMissingOrUnreadableIsNull(): void
    {
        self::assertNull(self::throttled(null)->retryAfter());
        self::assertNull(self::throttled('soon')->retryAfter());
    }

    private static function throttled(?string $retryAfter): RateLimitedException
    {
        $headers = $retryAfter === null ? [] : ['Retry-After' => $retryAfter];
        $exception = ErrorMapper::fromResponse(
            Http::request('POST', '/api/v2/token'),
            Http::json(429, [], $headers),
            ['detail' => 'Request was throttled.', 'code' => 'throttled'],
        );
        self::assertInstanceOf(RateLimitedException::class, $exception);

        return $exception;
    }
}
