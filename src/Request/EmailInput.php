<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Hydrator;

/**
 * An email address to check.
 */
final readonly class EmailInput implements JsonSerializable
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

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: Hydrator::string($data, 'email', 'EmailInput'),
        );
    }
}
