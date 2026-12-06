<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * A confirmation key from a confirmation email.
 */
final readonly class EmailConfirmationInput implements JsonSerializable
{
    /**
     * @param string $key The key from the confirmation link.
     */
    public function __construct(
        public string $key,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'key' => $this->key,
        ];
    }
}
