<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

use DateInterval;
use DateTimeImmutable;
use PayPossible\Support\Sleeper;
use Psr\Clock\ClockInterface;

/**
 * A clock that only moves when something sleeps or a test advances it, and
 * remembers every sleep.
 */
final class FakeClock implements ClockInterface, Sleeper
{
    /** @var list<float> */
    public array $sleeps = [];

    private DateTimeImmutable $now;

    public function __construct(string $now = '2026-12-05T12:00:00+00:00')
    {
        $this->now = new DateTimeImmutable($now);
    }

    public function now(): DateTimeImmutable
    {
        return $this->now;
    }

    public function sleep(float $seconds): void
    {
        $this->sleeps[] = $seconds;
        $this->advance($seconds);
    }

    public function advance(float $seconds): void
    {
        $this->now = $this->now->add(new DateInterval(sprintf('PT%dS', (int) floor($seconds))))
            ->modify(sprintf('+%d microseconds', (int) round(fmod($seconds, 1.0) * 1_000_000)));
    }

    public function timestamp(): int
    {
        return $this->now->getTimestamp();
    }
}
