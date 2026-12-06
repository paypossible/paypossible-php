<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * A new email address for the caller.
 */
final readonly class EmailCreate implements JsonSerializable
{
    /**
     * @param string $email The email address.
     */
    public function __construct(
        public string $email,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'email' => $this->email,
        ];
    }
}
