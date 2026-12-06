<?php

declare(strict_types=1);

namespace PayPossible\Tests\Conformance;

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
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;

/**
 * Every error response documented in the spec maps to the right exception,
 * with a code the SDK knows.
 */
#[CoversNothing]
final class ErrorExamplesTest extends TestCase
{
    /**
     * @param array<mixed> $body
     */
    #[DataProviderExternal(SpecExamples::class, 'errorExamples')]
    public function testExampleMapsToItsException(string $operationId, int $status, array $body): void
    {
        $exception = ErrorMapper::fromResponse(Http::request(), Http::json($status, $body), $body);

        self::assertSame(self::expectedClass($status, $body), $exception::class);

        if ($exception instanceof ValidationException) {
            self::assertFalse($exception->errors()->isEmpty(), 'Field errors were not parsed.');
            foreach ($exception->errors() as $path => $errors) {
                foreach ($errors as $error) {
                    self::assertSame($error->code, $error->knownCode()->value, sprintf('%s: unknown field error code "%s".', $path, $error->code));
                }
            }

            return;
        }

        self::assertNotNull($exception->knownErrorCode(), sprintf('Unknown error code "%s".', $exception->errorCode ?? ''));
    }

    /**
     * @param array<mixed> $body
     *
     * @return class-string<ApiException>
     */
    private static function expectedClass(int $status, array $body): string
    {
        $code = $body['code'] ?? null;
        $isErrorResponse = is_string($code) && is_string($body['detail'] ?? null);

        return match (true) {
            $status === 400 => $isErrorResponse ? BadRequestException::class : ValidationException::class,
            $status === 401 => AuthenticationException::class,
            $status === 403 => match ($code) {
                'account_locked' => AccountLockedException::class,
                'token_blacklisted' => TokenBlacklistedException::class,
                'transition_not_allowed' => TransitionNotAllowedException::class,
                default => PermissionDeniedException::class,
            },
            $status === 404 => NotFoundException::class,
            $status === 405 => MethodNotAllowedException::class,
            $status === 415 => UnsupportedMediaTypeException::class,
            $status === 429 => RateLimitedException::class,
            $status >= 500 => ServerException::class,
            default => ApiException::class,
        };
    }
}
