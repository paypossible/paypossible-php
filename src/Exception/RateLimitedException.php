<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use DateTimeImmutable;
use DateTimeInterface;

/**
 * HTTP 429 `throttled`: rate limit exceeded. Wait retryAfter() seconds
 * before trying again.
 */
final class RateLimitedException extends ApiException
{
    /**
     * Seconds to wait, from the `Retry-After` header; null when it is missing
     * or unreadable. An HTTP-date is converted to seconds from $now.
     */
    public function retryAfter(?DateTimeInterface $now = null): ?int
    {
        $value = trim($this->response->getHeaderLine('Retry-After'));
        if ($value === '') {
            return null;
        }

        if (ctype_digit($value)) {
            return (int) $value;
        }

        $date = DateTimeImmutable::createFromFormat(DateTimeInterface::RFC7231, $value);
        if ($date === false) {
            return null;
        }

        $now ??= new DateTimeImmutable();

        return max(0, $date->getTimestamp() - $now->getTimestamp());
    }
}
