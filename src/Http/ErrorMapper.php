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

        return match (true) {
            $status === 400 => new BadRequestException($request, $response, $code, $detail),
            $status === 401 => new AuthenticationException($request, $response, $code, $detail),
            $status === 403 => match ($code) {
                'account_locked' => new AccountLockedException($request, $response, $code, $detail),
                'token_blacklisted' => new TokenBlacklistedException($request, $response, $code, $detail),
                'transition_not_allowed' => new TransitionNotAllowedException($request, $response, $code, $detail),
                default => new PermissionDeniedException($request, $response, $code, $detail),
            },
            $status === 404 => new NotFoundException($request, $response, $code, $detail),
            $status === 405 => new MethodNotAllowedException($request, $response, $code, $detail),
            $status === 415 => new UnsupportedMediaTypeException($request, $response, $code, $detail),
            $status === 429 => new RateLimitedException($request, $response, $code, $detail),
            $status >= 500 => new ServerException($request, $response, $code, $detail),
            default => new ApiException($request, $response, $code, $detail),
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
