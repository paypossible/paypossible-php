<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\OrderItemCondition;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * A line on an order.
 */
final readonly class OrderItem
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'reference_id',
        'description',
        'quantity',
        'price',
        'amount',
        'brand',
        'condition',
        'sku',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Item identifier.
     * @param ?string $referenceId The merchant's reference.
     * @param string $description What it is.
     * @param int $quantity How many.
     * @param Money $price Price per unit.
     * @param Money $amount `price` × `quantity`.
     * @param ?string $brand Brand.
     * @param OrderItemCondition|string $condition New, refurbished or used.
     * @param ?string $sku Stock keeping unit.
     * @param DateTimeImmutable $dateCreated When the item was added.
     * @param DateTimeImmutable $dateUpdated When it last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public ?string $referenceId,
        public string $description,
        public int $quantity,
        public Money $price,
        public Money $amount,
        public ?string $brand,
        public OrderItemCondition|string $condition,
        public ?string $sku,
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
            id: Hydrator::string($data, 'id', 'OrderItem'),
            referenceId: Hydrator::nullableString($data, 'reference_id', 'OrderItem'),
            description: Hydrator::string($data, 'description', 'OrderItem'),
            quantity: Hydrator::int($data, 'quantity', 'OrderItem'),
            price: Hydrator::money($data, 'price', 'OrderItem'),
            amount: Hydrator::money($data, 'amount', 'OrderItem'),
            brand: Hydrator::nullableString($data, 'brand', 'OrderItem'),
            condition: Hydrator::enum($data, 'condition', 'OrderItem', OrderItemCondition::class),
            sku: Hydrator::nullableString($data, 'sku', 'OrderItem'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'OrderItem'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'OrderItem'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
