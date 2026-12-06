<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\ResidenceStatus;
use PayPossible\Enum\ResidenceType;
use PayPossible\Support\Hydrator;

/**
 * The applicant's home address.
 */
final readonly class LeadAddress
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['street1', 'street2', 'city', 'state', 'zip', 'address_length', 'type', 'status'];

    /**
     * @param ?string $street1 First line of the street address.
     * @param ?string $street2 Second line.
     * @param ?string $city City.
     * @param ?string $state Two-letter state code.
     * @param ?string $zip ZIP code.
     * @param ?int $addressLength Months at this address.
     * @param ResidenceType|string|null $type Kind of residence.
     * @param ResidenceStatus|string|null $status Owned or rented.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public ?string $street1,
        public ?string $street2,
        public ?string $city,
        public ?string $state,
        public ?string $zip,
        public ?int $addressLength,
        public ResidenceType|string|null $type,
        public ResidenceStatus|string|null $status,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            street1: Hydrator::nullableString($data, 'street1', 'LeadAddress'),
            street2: Hydrator::nullableString($data, 'street2', 'LeadAddress'),
            city: Hydrator::nullableString($data, 'city', 'LeadAddress'),
            state: Hydrator::nullableString($data, 'state', 'LeadAddress'),
            zip: Hydrator::nullableString($data, 'zip', 'LeadAddress'),
            addressLength: Hydrator::nullableInt($data, 'address_length', 'LeadAddress'),
            type: Hydrator::nullableEnum($data, 'type', 'LeadAddress', ResidenceType::class),
            status: Hydrator::nullableEnum($data, 'status', 'LeadAddress', ResidenceStatus::class),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
