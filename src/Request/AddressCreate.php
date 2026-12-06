<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\USState;
use PayPossible\Support\Omit;

/**
 * A new address for the caller. It is normalised before it is saved.
 */
final readonly class AddressCreate implements JsonSerializable
{
    /**
     * @param string $street1 First line of the street address.
     * @param string $city City.
     * @param USState|string $state Two-letter state code.
     * @param string $zip ZIP code.
     * @param string|null|Omit $street2 Second line: suite, apartment, etc.
     * @param bool|Omit $primary Make it the caller's primary address, replacing the current one.
     */
    public function __construct(
        public string $street1,
        public string $city,
        public USState|string $state,
        public string $zip,
        public string|Omit|null $street2 = Omit::Value,
        public bool|Omit $primary = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'street1' => $this->street1,
            'city' => $this->city,
            'state' => $this->state,
            'zip' => $this->zip,
            'street2' => $this->street2,
            'primary' => $this->primary,
        ];
    }
}
