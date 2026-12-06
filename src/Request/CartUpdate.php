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
 * Changes to a cart. Omitted fields are left unchanged.
 */
final readonly class CartUpdate implements JsonSerializable
{
    /**
     * @param string|null|Omit $purchaseOrder The store's purchase order number.
     * @param string|null|Omit $referenceId The store's reference.
     * @param Money|int|string|null|Omit $tax Tax; not negative.
     * @param Money|int|string|null|Omit $shipping Shipping; not negative.
     * @param Money|int|string|null|Omit $discount Discount; not negative.
     * @param list<CartItemInput>|null|Omit $items The cart's complete list of items: items with an `id` are updated, items without are added and items left out are removed. Omit it to keep the items as they are.
     */
    public function __construct(
        public string|Omit|null $purchaseOrder = Omit::Value,
        public string|Omit|null $referenceId = Omit::Value,
        public Money|int|string|Omit|null $tax = Omit::Value,
        public Money|int|string|Omit|null $shipping = Omit::Value,
        public Money|int|string|Omit|null $discount = Omit::Value,
        public array|Omit|null $items = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'purchase_order' => $this->purchaseOrder,
            'reference_id' => $this->referenceId,
            'tax' => $this->tax,
            'shipping' => $this->shipping,
            'discount' => $this->discount,
            'items' => $this->items,
        ];
    }
}
