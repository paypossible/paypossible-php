<?php

declare(strict_types=1);

namespace PayPossible\Support;

/**
 * Pauses between retries and task polls. Swap it out (with a PSR-20 clock)
 * to test timing without waiting.
 */
interface Sleeper
{
    public function sleep(float $seconds): void;
}
