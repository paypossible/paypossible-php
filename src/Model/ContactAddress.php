<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\USState;
use PayPossible\Support\Hydrator;

/**
 * A business or merchant's postal address.
 */
final readonly class ContactAddress
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'street1', 'street2', 'city', 'state', 'zip'];

    /**
     * @param string $id Address identifier.
     * @param string $street1 First line of the street address.
     * @param ?string $street2 Second line: suite, etc.
     * @param string $city City.
     * @param USState|string $state Two-letter state code.
     * @param string $zip ZIP code.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $street1,
        public ?string $street2,
        public string $city,
        public USState|string $state,
        public string $zip,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'ContactAddress'),
            street1: Hydrator::string($data, 'street1', 'ContactAddress'),
            street2: Hydrator::nullableString($data, 'street2', 'ContactAddress'),
            city: Hydrator::string($data, 'city', 'ContactAddress'),
            state: Hydrator::enum($data, 'state', 'ContactAddress', USState::class),
            zip: Hydrator::string($data, 'zip', 'ContactAddress'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
