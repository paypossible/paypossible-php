<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * Goods to be financed.
 */
final readonly class Cart
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'purchase_order',
        'reference_id',
        'tax',
        'shipping',
        'discount',
        'subtotal',
        'total',
        'items',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Cart identifier. Anyone holding it can use the cart until a lead does.
     * @param ?string $purchaseOrder The store's purchase order number.
     * @param ?string $referenceId The store's reference.
     * @param Money $tax Tax.
     * @param Money $shipping Shipping.
     * @param Money $discount Discount.
     * @param Money $subtotal Sum of the items' amounts.
     * @param Money $total `subtotal` + `tax` + `shipping` − `discount`.
     * @param list<CartItem> $items The items.
     * @param DateTimeImmutable $dateCreated When the cart was created.
     * @param DateTimeImmutable $dateUpdated When it last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public ?string $purchaseOrder,
        public ?string $referenceId,
        public Money $tax,
        public Money $shipping,
        public Money $discount,
        public Money $subtotal,
        public Money $total,
        public array $items,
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
            id: Hydrator::string($data, 'id', 'Cart'),
            purchaseOrder: Hydrator::nullableString($data, 'purchase_order', 'Cart'),
            referenceId: Hydrator::nullableString($data, 'reference_id', 'Cart'),
            tax: Hydrator::money($data, 'tax', 'Cart'),
            shipping: Hydrator::money($data, 'shipping', 'Cart'),
            discount: Hydrator::money($data, 'discount', 'Cart'),
            subtotal: Hydrator::money($data, 'subtotal', 'Cart'),
            total: Hydrator::money($data, 'total', 'Cart'),
            items: Hydrator::objectList($data, 'items', 'Cart', CartItem::fromArray(...)),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Cart'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Cart'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
