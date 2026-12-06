<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\OrderStatus;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * A purchase at a merchant, paid for with the customer's financing.
 */
final readonly class Order
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'status',
        'customer',
        'merchant_id',
        'lead_id',
        'loan_id',
        'purchase_order',
        'reference_id',
        'alternate_id',
        'service_date',
        'tax',
        'shipping',
        'discount',
        'fee',
        'total',
        'date_created',
        'date_updated',
        'date_approved',
        'date_shipped',
        'date_paid',
        'date_cancelled',
        'date_refunded',
    ];

    /**
     * @param string $id Order identifier.
     * @param OrderStatus|string $status Where the order is.
     * @param UserSummary $customer The customer's account.
     * @param string $merchantId The merchant.
     * @param ?string $leadId The lead it came from, if any.
     * @param ?string $loanId The loan paying for it, if any.
     * @param ?string $purchaseOrder The merchant's purchase order number.
     * @param ?string $referenceId The merchant's reference.
     * @param ?string $alternateId Another reference, e.g. from an integration.
     * @param ?DateTimeImmutable $serviceDate When goods were delivered or work done.
     * @param Money $tax Tax.
     * @param Money $shipping Shipping.
     * @param Money $discount Discount.
     * @param Money $fee Fee passed on to the customer.
     * @param Money $total Total: items + tax + shipping + fee − discount.
     * @param DateTimeImmutable $dateCreated When the order was created.
     * @param DateTimeImmutable $dateUpdated When it last changed.
     * @param ?DateTimeImmutable $dateApproved When the customer approved it.
     * @param ?DateTimeImmutable $dateShipped When it shipped.
     * @param ?DateTimeImmutable $datePaid When the merchant was paid.
     * @param ?DateTimeImmutable $dateCancelled When it was cancelled.
     * @param ?DateTimeImmutable $dateRefunded When it was refunded.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public OrderStatus|string $status,
        public UserSummary $customer,
        public string $merchantId,
        public ?string $leadId,
        public ?string $loanId,
        public ?string $purchaseOrder,
        public ?string $referenceId,
        public ?string $alternateId,
        public ?DateTimeImmutable $serviceDate,
        public Money $tax,
        public Money $shipping,
        public Money $discount,
        public Money $fee,
        public Money $total,
        public DateTimeImmutable $dateCreated,
        public DateTimeImmutable $dateUpdated,
        public ?DateTimeImmutable $dateApproved,
        public ?DateTimeImmutable $dateShipped,
        public ?DateTimeImmutable $datePaid,
        public ?DateTimeImmutable $dateCancelled,
        public ?DateTimeImmutable $dateRefunded,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Order'),
            status: Hydrator::enum($data, 'status', 'Order', OrderStatus::class),
            customer: Hydrator::object($data, 'customer', 'Order', UserSummary::fromArray(...)),
            merchantId: Hydrator::string($data, 'merchant_id', 'Order'),
            leadId: Hydrator::nullableString($data, 'lead_id', 'Order'),
            loanId: Hydrator::nullableString($data, 'loan_id', 'Order'),
            purchaseOrder: Hydrator::nullableString($data, 'purchase_order', 'Order'),
            referenceId: Hydrator::nullableString($data, 'reference_id', 'Order'),
            alternateId: Hydrator::nullableString($data, 'alternate_id', 'Order'),
            serviceDate: Hydrator::nullableDate($data, 'service_date', 'Order'),
            tax: Hydrator::money($data, 'tax', 'Order'),
            shipping: Hydrator::money($data, 'shipping', 'Order'),
            discount: Hydrator::money($data, 'discount', 'Order'),
            fee: Hydrator::money($data, 'fee', 'Order'),
            total: Hydrator::money($data, 'total', 'Order'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Order'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Order'),
            dateApproved: Hydrator::nullableDateTime($data, 'date_approved', 'Order'),
            dateShipped: Hydrator::nullableDateTime($data, 'date_shipped', 'Order'),
            datePaid: Hydrator::nullableDateTime($data, 'date_paid', 'Order'),
            dateCancelled: Hydrator::nullableDateTime($data, 'date_cancelled', 'Order'),
            dateRefunded: Hydrator::nullableDateTime($data, 'date_refunded', 'Order'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
