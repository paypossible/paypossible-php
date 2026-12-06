<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;

/**
 * A cart's new contents. Omitted amounts are reset to 0.00 and omitted
 * references cleared.
 */
final readonly class CartReplace implements JsonSerializable
{
    /**
     * @param list<CartItemInput> $items The items; at least one.
     * @param string|null|Omit $purchaseOrder The store's purchase order number.
     * @param string|null|Omit $referenceId The store's reference.
     * @param Money|int|string|null|Omit $tax Tax; not negative.
     * @param Money|int|string|null|Omit $shipping Shipping; not negative.
     * @param Money|int|string|null|Omit $discount Discount; not negative.
     */
    public function __construct(
        public array $items,
        public string|Omit|null $purchaseOrder = Omit::Value,
        public string|Omit|null $referenceId = Omit::Value,
        public Money|int|string|Omit|null $tax = Omit::Value,
        public Money|int|string|Omit|null $shipping = Omit::Value,
        public Money|int|string|Omit|null $discount = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'items' => $this->items,
            'purchase_order' => $this->purchaseOrder,
            'reference_id' => $this->referenceId,
            'tax' => $this->tax,
            'shipping' => $this->shipping,
            'discount' => $this->discount,
        ];
    }
}
