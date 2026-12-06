<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\TransferStatus;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * A movement of funds between PayPossible, businesses and customers.
 */
final readonly class Transfer
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'status',
        'amount',
        'source',
        'destination',
        'source_id',
        'destination_id',
        'parent_id',
        'order_id',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Transfer identifier.
     * @param TransferStatus|string $status Where the transfer is.
     * @param Money $amount Amount transferred.
     * @param ?string $source Where the funds come from, for display.
     * @param ?string $destination Where the funds go, for display.
     * @param ?string $sourceId The funding source the funds come from, if a bank account.
     * @param ?string $destinationId The funding source the funds go to, if a bank account.
     * @param ?string $parentId The transfer this one is part of (e.g. a fee), if any.
     * @param ?string $orderId The order the transfer pays, if any.
     * @param DateTimeImmutable $dateCreated When the transfer was created.
     * @param DateTimeImmutable $dateUpdated When the transfer last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public TransferStatus|string $status,
        public Money $amount,
        public ?string $source,
        public ?string $destination,
        public ?string $sourceId,
        public ?string $destinationId,
        public ?string $parentId,
        public ?string $orderId,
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
            id: Hydrator::string($data, 'id', 'Transfer'),
            status: Hydrator::enum($data, 'status', 'Transfer', TransferStatus::class),
            amount: Hydrator::money($data, 'amount', 'Transfer'),
            source: Hydrator::nullableString($data, 'source', 'Transfer'),
            destination: Hydrator::nullableString($data, 'destination', 'Transfer'),
            sourceId: Hydrator::nullableString($data, 'source_id', 'Transfer'),
            destinationId: Hydrator::nullableString($data, 'destination_id', 'Transfer'),
            parentId: Hydrator::nullableString($data, 'parent_id', 'Transfer'),
            orderId: Hydrator::nullableString($data, 'order_id', 'Transfer'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Transfer'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Transfer'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
