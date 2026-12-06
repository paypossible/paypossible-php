<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Omit;

/**
 * Where to send a passcode: exactly one of an email address or a phone.
 */
final readonly class OTPCreate implements JsonSerializable
{
    /**
     * @param string|null|Omit $email Email address of an existing consumer account. The passcode is emailed to it.
     * @param string|null|Omit $phone Phone number of an existing consumer account, in E.164 format. The passcode is sent by text message.
     */
    public function __construct(
        public string|Omit|null $email = Omit::Value,
        public string|Omit|null $phone = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
