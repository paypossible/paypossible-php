<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use Psr\Http\Message\ResponseInterface;
use RuntimeException;
use Throwable;

/**
 * The API answered in a way the SDK can't use: a redirect, a success
 * response that isn't JSON, or a pagination link to another host.
 */
final class UnexpectedResponseException extends RuntimeException implements PayPossibleException
{
    public function __construct(
        string $message,
        public readonly ?ResponseInterface $response = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, 0, $previous);
    }
}
