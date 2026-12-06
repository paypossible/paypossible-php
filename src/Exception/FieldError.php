<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * One problem with an input field.
 */
final readonly class FieldError
{
    /**
     * @param string $code    stable and machine-readable, e.g. "required" or "po_box";
     *                        treat a code you don't recognise like "invalid"
     * @param string $message for people; may change
     */
    public function __construct(
        public string $code,
        public string $message,
    ) {}
}
