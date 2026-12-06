<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Redact;

/**
 * A JWT to refresh or check.
 */
final readonly class TokenInput implements JsonSerializable
{
    /**
     * @param string $token A JWT.
     */
    public function __construct(
        public string $token,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'token' => $this->token,
        ];
    }

    /**
     * Hides $token from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'token' => Redact::value($this->token),
        ]);
    }
}
