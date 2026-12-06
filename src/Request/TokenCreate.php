<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Redact;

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

    /**
     * Hides $password from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'password' => Redact::value($this->password),
        ]);
    }
}
