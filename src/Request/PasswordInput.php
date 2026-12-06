<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Redact;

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
