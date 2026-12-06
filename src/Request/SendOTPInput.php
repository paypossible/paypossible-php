<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\OTPChannel;

/**
 * Where to send the one-time passcode.
 */
final readonly class SendOTPInput implements JsonSerializable
{
    /**
     * @param OTPChannel|string $channel Email or text message.
     */
    public function __construct(
        public OTPChannel|string $channel,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'channel' => $this->channel,
        ];
    }
}
