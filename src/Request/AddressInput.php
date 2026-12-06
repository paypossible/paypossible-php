<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\ResidenceStatus;
use PayPossible\Enum\ResidenceType;
use PayPossible\Enum\USState;
use PayPossible\Support\Omit;

/**
 * The applicant's home address. It is normalised before it is saved.
 */
final readonly class AddressInput implements JsonSerializable
{
    /**
     * @param string|null|Omit $street1 First line of the street address. Not a P.O. box.
     * @param string|null|Omit $street2 Second line: suite, apartment, etc.
     * @param string|null|Omit $city City.
     * @param USState|string|null|Omit $state Two-letter state code.
     * @param string|null|Omit $zip ZIP code: ##### or #####-####.
     * @param int|null|Omit $addressLength Months at this address.
     * @param ResidenceType|string|null|Omit $type Kind of residence.
     * @param ResidenceStatus|string|null|Omit $status Owned or rented.
     */
    public function __construct(
        public string|Omit|null $street1 = Omit::Value,
        public string|Omit|null $street2 = Omit::Value,
        public string|Omit|null $city = Omit::Value,
        public USState|string|Omit|null $state = Omit::Value,
        public string|Omit|null $zip = Omit::Value,
        public int|Omit|null $addressLength = Omit::Value,
        public ResidenceType|string|Omit|null $type = Omit::Value,
        public ResidenceStatus|string|Omit|null $status = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'street1' => $this->street1,
            'street2' => $this->street2,
            'city' => $this->city,
            'state' => $this->state,
            'zip' => $this->zip,
            'address_length' => $this->addressLength,
            'type' => $this->type,
            'status' => $this->status,
        ];
    }
}
