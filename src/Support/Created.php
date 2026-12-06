<?php

declare(strict_types=1);

namespace PayPossible\Support;

/**
 * The result of an operation that either creates an object or returns an
 * existing one, e.g. creating a loan's order when it already has a pending
 * or sent one.
 *
 * @template T
 */
final readonly class Created
{
    /**
     * @param T    $value   the new or existing object
     * @param bool $created true when the object was created (201), false when it already existed (200)
     */
    public function __construct(
        public mixed $value,
        public bool $created,
    ) {}
}
