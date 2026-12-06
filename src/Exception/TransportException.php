<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use RuntimeException;

/**
 * The request couldn't be sent or no response arrived (DNS, connection,
 * TLS or timeout failure). The HTTP client's exception is the previous one.
 */
final class TransportException extends RuntimeException implements PayPossibleException
{
    public function __construct(
        public readonly RequestInterface $request,
        ClientExceptionInterface $previous,
    ) {
        parent::__construct(
            sprintf('%s %s failed: %s', $request->getMethod(), $request->getUri()->getPath(), $previous->getMessage()),
            0,
            $previous,
        );
    }
}
