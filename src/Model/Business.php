<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\BusinessType;
use PayPossible\Enum\CustomerStatus;
use PayPossible\Support\Hydrator;

/**
 * A business: the company that owns merchants and receives payments.
 */
final readonly class Business
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'name',
        'dba',
        'type',
        'status',
        'classification',
        'address',
        'phone',
        'email',
        'website',
        'ein',
        'facilitator_fee',
        'auto_sweep',
        'fee_passthrough',
        'allow_refunds',
        'refund_period',
        'channel_partner',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Business identifier.
     * @param string $name Legal name.
     * @param string $dba "Doing business as" name; blank if the same.
     * @param BusinessType|string $type Legal structure.
     * @param CustomerStatus|string|null $status Payments verification status; null if not set up.
     * @param ?ClassificationRef $classification Industry classification.
     * @param ?ContactAddress $address Postal address.
     * @param ?ContactPhone $phone Phone number.
     * @param ?ContactEmail $email Email address.
     * @param ?string $website Website.
     * @param string $ein Employer Identification Number; blank for sole proprietors.
     * @param string $facilitatorFee Percentage of each transaction PayPossible collects.
     * @param bool $autoSweep Whether funds are swept to the bank automatically.
     * @param bool $feePassthrough Whether the facilitator fee is passed to customers.
     * @param bool $allowRefunds Whether orders may be refunded.
     * @param int $refundPeriod Days after payment during which refunds are allowed.
     * @param ?string $channelPartner Username of the business's channel partner (ISO), if any.
     * @param DateTimeImmutable $dateCreated When the business was created.
     * @param DateTimeImmutable $dateUpdated When the business last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $dba,
        public BusinessType|string $type,
        public CustomerStatus|string|null $status,
        public ?ClassificationRef $classification,
        public ?ContactAddress $address,
        public ?ContactPhone $phone,
        public ?ContactEmail $email,
        public ?string $website,
        public string $ein,
        public string $facilitatorFee,
        public bool $autoSweep,
        public bool $feePassthrough,
        public bool $allowRefunds,
        public int $refundPeriod,
        public ?string $channelPartner,
        public DateTimeImmutable $dateCreated,
        public DateTimeImmutable $dateUpdated,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Business'),
            name: Hydrator::string($data, 'name', 'Business'),
            dba: Hydrator::string($data, 'dba', 'Business'),
            type: Hydrator::enum($data, 'type', 'Business', BusinessType::class),
            status: Hydrator::nullableEnum($data, 'status', 'Business', CustomerStatus::class),
            classification: Hydrator::nullableObject($data, 'classification', 'Business', ClassificationRef::fromArray(...)),
            address: Hydrator::nullableObject($data, 'address', 'Business', ContactAddress::fromArray(...)),
            phone: Hydrator::nullableObject($data, 'phone', 'Business', ContactPhone::fromArray(...)),
            email: Hydrator::nullableObject($data, 'email', 'Business', ContactEmail::fromArray(...)),
            website: Hydrator::nullableString($data, 'website', 'Business'),
            ein: Hydrator::string($data, 'ein', 'Business'),
            facilitatorFee: Hydrator::string($data, 'facilitator_fee', 'Business'),
            autoSweep: Hydrator::bool($data, 'auto_sweep', 'Business'),
            feePassthrough: Hydrator::bool($data, 'fee_passthrough', 'Business'),
            allowRefunds: Hydrator::bool($data, 'allow_refunds', 'Business'),
            refundPeriod: Hydrator::int($data, 'refund_period', 'Business'),
            channelPartner: Hydrator::nullableString($data, 'channel_partner', 'Business'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Business'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Business'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
