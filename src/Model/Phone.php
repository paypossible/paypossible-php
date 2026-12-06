<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\PhoneNumberType;
use PayPossible\Support\Hydrator;

/**
 * A phone number.
 */
final readonly class Phone
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'user', 'number', 'type', 'verified', 'primary', 'date_added', 'date_updated'];

    /**
     * @param string $id Phone number identifier.
     * @param UserSummary $user The user the number belongs to.
     * @param string $number The number in E.164 format.
     * @param PhoneNumberType|string|null $type The kind of line.
     * @param bool $verified Whether the user has proved they own it.
     * @param bool $primary Whether this is the user's primary number.
     * @param DateTimeImmutable $dateAdded When the number was added.
     * @param DateTimeImmutable $dateUpdated When the number last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public UserSummary $user,
        public string $number,
        public PhoneNumberType|string|null $type,
        public bool $verified,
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
            id: Hydrator::string($data, 'id', 'Phone'),
            user: Hydrator::object($data, 'user', 'Phone', UserSummary::fromArray(...)),
            number: Hydrator::string($data, 'number', 'Phone'),
            type: Hydrator::nullableEnum($data, 'type', 'Phone', PhoneNumberType::class),
            verified: Hydrator::bool($data, 'verified', 'Phone'),
            primary: Hydrator::bool($data, 'primary', 'Phone'),
            dateAdded: Hydrator::dateTime($data, 'date_added', 'Phone'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Phone'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
