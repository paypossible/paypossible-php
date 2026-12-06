<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use PayPossible\Enum\ErrorCode;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RuntimeException;

/**
 * The API returned an error status (4xx or 5xx).
 *
 * Subclasses identify the status and, for codes that change what a caller
 * should do, the error code. Branch on the class or on `$errorCode`, which
 * is stable; `$detail` is for people and may change.
 */
class ApiException extends RuntimeException implements PayPossibleException
{
    /**
     * @param ?string $errorCode the API's machine-readable `code`, e.g. "not_found";
     *                           null when the body had none (e.g. a proxy error page)
     * @param ?string $detail    the API's human-readable `detail`, or the HTTP reason phrase
     */
    public function __construct(
        public readonly RequestInterface $request,
        public readonly ResponseInterface $response,
        public readonly ?string $errorCode,
        public readonly ?string $detail,
    ) {
        parent::__construct(self::buildMessage($request, $response, $errorCode, $detail), $response->getStatusCode());
    }

    public function statusCode(): int
    {
        return $this->response->getStatusCode();
    }

    /**
     * Whether the error's code is any of the given ones.
     *
     *     if ($e->is(ErrorCode::LoanDeclined, ErrorCode::LoanLocked)) { … }
     */
    public function is(ErrorCode|string ...$codes): bool
    {
        foreach ($codes as $code) {
            if ($this->errorCode === ($code instanceof ErrorCode ? $code->value : $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * The error code as an enum; null when there was none, or it was added to
     * the API after this SDK version (see $errorCode for the raw string).
     */
    public function knownErrorCode(): ?ErrorCode
    {
        return $this->errorCode === null ? null : ErrorCode::tryFrom($this->errorCode);
    }

    private static function buildMessage(
        RequestInterface $request,
        ResponseInterface $response,
        ?string $errorCode,
        ?string $detail,
    ): string {
        $message = sprintf(
            '%s %s returned %d',
            $request->getMethod(),
            $request->getUri()->getPath(),
            $response->getStatusCode(),
        );
        if ($errorCode !== null) {
            $message .= ' ' . $errorCode;
        }
        if ($detail !== null && $detail !== '') {
            $message .= ': ' . $detail;
        }

        return $message;
    }
}
