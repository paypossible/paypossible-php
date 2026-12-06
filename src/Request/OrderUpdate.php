<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use DateTimeInterface;
use JsonSerializable;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;

/**
 * Changes to an order. Omitted fields are left unchanged.
 */
final readonly class OrderUpdate implements JsonSerializable
{
    /**
     * @param string|null|Omit $merchantId The merchant (its `id`). Business and ISO accounts may only use their own businesses' merchants.
     * @param string|null|Omit $merchantCode Or the merchant's public `code`, instead of `merchant_id`.
     * @param string|null|Omit $leadId The application the order is for, which the caller can see; its applicant becomes the order's customer.
     * @param CustomerInput|null|Omit $customer Or the customer, by email, instead of `lead_id`.
     * @param string|null|Omit $purchaseOrder Your purchase order number.
     * @param string|null|Omit $referenceId Your reference.
     * @param DateTimeInterface|string|null|Omit $serviceDate When goods were delivered or work done.
     * @param Money|int|string|null|Omit $tax Tax; not negative.
     * @param Money|int|string|null|Omit $shipping Shipping; not negative.
     * @param Money|int|string|null|Omit $discount Discount; not negative.
     * @param list<OrderItemInput>|null|Omit $items The order's complete list of items: items with an `id` are updated, items without are added and items left out are removed. Omit it to keep the items as they are.
     */
    public function __construct(
        public string|Omit|null $merchantId = Omit::Value,
        public string|Omit|null $merchantCode = Omit::Value,
        public string|Omit|null $leadId = Omit::Value,
        public CustomerInput|Omit|null $customer = Omit::Value,
        public string|Omit|null $purchaseOrder = Omit::Value,
        public string|Omit|null $referenceId = Omit::Value,
        public DateTimeInterface|string|Omit|null $serviceDate = Omit::Value,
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
            'merchant_id' => $this->merchantId,
            'merchant_code' => $this->merchantCode,
            'lead_id' => $this->leadId,
            'customer' => $this->customer,
            'purchase_order' => $this->purchaseOrder,
            'reference_id' => $this->referenceId,
            'service_date' => $this->serviceDate instanceof DateTimeInterface ? $this->serviceDate->format('Y-m-d') : $this->serviceDate,
            'tax' => $this->tax,
            'shipping' => $this->shipping,
            'discount' => $this->discount,
            'items' => $this->items,
        ];
    }
}
