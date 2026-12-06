<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\AddressType;
use PayPossible\Enum\USState;
use PayPossible\Support\Hydrator;

/**
 * A postal address.
 */
final readonly class Address
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'user',
        'type',
        'street1',
        'street2',
        'city',
        'state',
        'zip',
        'primary',
        'date_added',
        'date_updated',
    ];

    /**
     * @param string $id Address identifier.
     * @param UserSummary $user The user the address belongs to.
     * @param AddressType|string|null $type What kind of place it is.
     * @param string $street1 First line of the street address.
     * @param ?string $street2 Second line: suite, apartment, etc.
     * @param string $city City.
     * @param USState|string $state Two-letter state code.
     * @param string $zip ZIP code.
     * @param bool $primary Whether this is the user's primary address.
     * @param DateTimeImmutable $dateAdded When the address was added.
     * @param DateTimeImmutable $dateUpdated When the address last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public UserSummary $user,
        public AddressType|string|null $type,
        public string $street1,
        public ?string $street2,
        public string $city,
        public USState|string $state,
        public string $zip,
        public bool $primary,
        public DateTimeImmutable $dateAdded,
        public DateTimeImmutable $dateUpdated,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Address'),
            user: Hydrator::object($data, 'user', 'Address', UserSummary::fromArray(...)),
            type: Hydrator::nullableEnum($data, 'type', 'Address', AddressType::class),
            street1: Hydrator::string($data, 'street1', 'Address'),
            street2: Hydrator::nullableString($data, 'street2', 'Address'),
            city: Hydrator::string($data, 'city', 'Address'),
            state: Hydrator::enum($data, 'state', 'Address', USState::class),
            zip: Hydrator::string($data, 'zip', 'Address'),
            primary: Hydrator::bool($data, 'primary', 'Address'),
            dateAdded: Hydrator::dateTime($data, 'date_added', 'Address'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Address'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
