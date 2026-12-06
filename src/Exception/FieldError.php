<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use PayPossible\Enum\FieldErrorCode;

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

    /**
     * Whether the error's code is any of the given ones.
     */
    public function is(FieldErrorCode|string ...$codes): bool
    {
        foreach ($codes as $code) {
            if ($this->code === ($code instanceof FieldErrorCode ? $code->value : $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * The code as an enum. A code added to the API after this SDK version is
     * reported as FieldErrorCode::Invalid, as the API asks clients to treat
     * unknown codes; $code keeps the raw string.
     */
    public function knownCode(): FieldErrorCode
    {
        return FieldErrorCode::tryFrom($this->code) ?? FieldErrorCode::Invalid;
    }
}
