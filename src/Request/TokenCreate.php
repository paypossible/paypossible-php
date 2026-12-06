<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * A login with a username or email address and a password.
 */
final readonly class TokenCreate implements JsonSerializable
{
    /**
     * @param string $username The user's username or email address.
     * @param string $password The user's password.
     */
    public function __construct(
        public string $username,
        public string $password,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'username' => $this->username,
            'password' => $this->password,
        ];
    }
}
