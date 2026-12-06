<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Redact;

/**
 * The passcode the user received.
 */
final readonly class OTPVerify implements JsonSerializable
{
    /**
     * @param string $code The 6-digit passcode.
     */
    public function __construct(
        public string $code,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'code' => $this->code,
        ];
    }

    /**
     * Hides $code from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'code' => Redact::value($this->code),
        ]);
    }
}
