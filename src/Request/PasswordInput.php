<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * A candidate password.
 */
final readonly class PasswordInput implements JsonSerializable
{
    /**
     * @param string $password The password to check.
     */
    public function __construct(
        public string $password,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'password' => $this->password,
        ];
    }
}
