<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Omit;
use PayPossible\Support\Redact;

/**
 * The current user's details. `email`, `first_name` and `last_name` are
 * required; omitted optional fields are left unchanged.
 */
final readonly class UserReplace implements JsonSerializable
{
    /**
     * @param string $email Email address.
     * @param string $firstName Given name.
     * @param string $lastName Family name.
     * @param string|null|Omit $username Login name.
     * @param string|null|Omit $password New password. Requires `current_password`.
     * @param string|null|Omit $currentPassword The current password, required to change it.
     */
    public function __construct(
        public string $email,
        public string $firstName,
        public string $lastName,
        public string|Omit|null $username = Omit::Value,
        public string|Omit|null $password = Omit::Value,
        public string|Omit|null $currentPassword = Omit::Value,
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
            'username' => $this->username,
            'password' => $this->password,
            'current_password' => $this->currentPassword,
        ];
    }

    /**
     * Hides $password, $currentPassword from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'password' => Redact::value($this->password),
            'currentPassword' => Redact::value($this->currentPassword),
        ]);
    }
}
