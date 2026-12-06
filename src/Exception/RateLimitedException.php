<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

/**
 * HTTP 429 `throttled`: rate limit exceeded. Wait retryAfter() seconds
 * before trying again.
 */
final class RateLimitedException extends ApiException
{
    private const string HTTP_DATE = 'D, d M Y H:i:s \G\M\T';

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

        // An HTTP-date is always GMT (RFC 9110). Spelled out because PHP 8.5
        // deprecates DateTimeInterface::RFC7231.
        $date = DateTimeImmutable::createFromFormat(self::HTTP_DATE, $value, new DateTimeZone('UTC'));
        if ($date === false) {
            return null;
        }

        $now ??= new DateTimeImmutable();

        return max(0, $date->getTimestamp() - $now->getTimestamp());
    }
}
