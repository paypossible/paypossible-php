<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\OTPChannel;
use PayPossible\Support\Redact;

/**
 * The one-time passcode the customer received.
 */
final readonly class ValidateOTPInput implements JsonSerializable
{
    /**
     * @param OTPChannel|string $channel How it was sent.
     * @param string $code The code, as many characters as the lender sends (4 or 6).
     */
    public function __construct(
        public OTPChannel|string $channel,
        public string $code,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'channel' => $this->channel,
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
