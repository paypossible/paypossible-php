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
 * An order's new details, as in updateOrder, except that the items are
 * required and omitted amounts and references are reset.
 */
final readonly class OrderReplace implements JsonSerializable
{
    /**
     * @param list<OrderItemInput> $items The order's complete list of items.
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
     */
    public function __construct(
        public array $items,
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
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'items' => $this->items,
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
        ];
    }
}
