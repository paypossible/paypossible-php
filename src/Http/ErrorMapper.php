<?php

declare(strict_types=1);

namespace PayPossible\Http;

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
use PayPossible\Exception\ValidationErrors;
use PayPossible\Exception\ValidationException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Turns an error response (4xx or 5xx) into the matching exception.
 *
 * The API sends two error shapes. Most errors are `{"detail": ..., "code": ...}`;
 * invalid input (400) is a tree of field errors instead.
 */
final class ErrorMapper
{
    /**
     * @param mixed $data the decoded response body, or null when it wasn't JSON
     */
    public static function fromResponse(RequestInterface $request, ResponseInterface $response, mixed $data): ApiException
    {
        $status = $response->getStatusCode();
        [$code, $detail] = self::readError($data);
        $detail ??= $response->getReasonPhrase() !== '' ? $response->getReasonPhrase() : null;

        if ($status === 400 && $code === null && is_array($data)) {
            return new ValidationException($request, $response, new ValidationErrors($data));
        }

        $class = self::exceptionClass($status, $code);

        return new $class($request, $response, $code, $detail);
    }

    /**
     * The exception class for an `ErrorResponse` with this status and code.
     * Field errors (a 400 without a code) are a ValidationException instead.
     *
     * The generator uses this to document what each resource method throws.
     *
     * @return class-string<ApiException>
     */
    public static function exceptionClass(int $status, ?string $code): string
    {
        return match (true) {
            $status === 400 => BadRequestException::class,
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

    /**
     * @return array{?string, ?string} the error's code and detail, when the body is an ErrorResponse
     */
    private static function readError(mixed $data): array
    {
        if (!is_array($data) || !isset($data['code'], $data['detail'])) {
            return [null, null];
        }
        if (!is_string($data['code']) || !is_string($data['detail'])) {
            return [null, null];
        }

        return [$data['code'], $data['detail']];
    }
}
