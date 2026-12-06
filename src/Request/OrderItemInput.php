<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\OrderItemCondition;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;

/**
 * An order line. With `id`, the existing item is updated; without, one is added.
 */
final readonly class OrderItemInput implements JsonSerializable
{
    /**
     * @param string $description What it is.
     * @param int $quantity How many; at least 1.
     * @param Money|int|string $price Price per unit; more than 0.00.
     * @param string|null|Omit $id When updating: an existing item's `id`, to change that item; omit it for a new item. Ignored when creating. New items get their `id` in the response.
     * @param string|null|Omit $referenceId Your reference for the item.
     * @param string|null|Omit $brand Brand.
     * @param string|null|Omit $sku Stock keeping unit.
     * @param OrderItemCondition|string|Omit $condition New (default), refurbished or used.
     */
    public function __construct(
        public string $description,
        public int $quantity,
        public Money|int|string $price,
        public string|Omit|null $id = Omit::Value,
        public string|Omit|null $referenceId = Omit::Value,
        public string|Omit|null $brand = Omit::Value,
        public string|Omit|null $sku = Omit::Value,
        public OrderItemCondition|string|Omit $condition = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'description' => $this->description,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'id' => $this->id,
            'reference_id' => $this->referenceId,
            'brand' => $this->brand,
            'sku' => $this->sku,
            'condition' => $this->condition,
        ];
    }
}
