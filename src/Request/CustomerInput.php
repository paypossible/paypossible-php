<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * The customer, found by email or given a new account.
 */
final readonly class CustomerInput implements JsonSerializable
{
    /**
     * @param string $email The customer's email. If no account has it, a consumer account is created (no email is sent). An email belonging to an account other than the caller's is a field error: give existing customers by `lead_id`.
     * @param string $firstName Given name.
     * @param string $lastName Family name.
     */
    public function __construct(
        public string $email,
        public string $firstName,
        public string $lastName,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'email' => $this->email,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
        ];
    }
}
