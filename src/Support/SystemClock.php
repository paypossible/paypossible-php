<?php

declare(strict_types=1);

namespace PayPossible\Support;

use DateTimeImmutable;
use Psr\Clock\ClockInterface;

/**
 * The real time, as a PSR-20 clock.
 */
final readonly class SystemClock implements ClockInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}
