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
use PayPossible\Support\Redact;

/**
 * An order with its items and available actions. With the background task this action queued.
 */
final readonly class OrderDetailWithTask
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
        'items',
        'parts',
        'subtotal',
        'errors',
        'approval_url',
        'order_url',
        'actions',
        'task_id',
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
     * @param list<OrderItem> $items The order's lines.
     * @param list<OrderPart> $parts Installed parts, once shipped.
     * @param Money $subtotal Sum of the items.
     * @param mixed $errors Problems reported when sending, if any.
     * @param ?string $approvalUrl Where the lender asks the customer to approve.
     * @param ?string $orderUrl The customer's page for the order. Includes the customer's login token when the caller is the customer, staff or an admin of the merchant's business.
     * @param OrderActions $actions What the caller may do now.
     * @param ?string $taskId The background task this request queued, to follow with `getTask`; null when nothing was queued. When it has finished, read the resource for the outcome.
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
        public array $items,
        public array $parts,
        public Money $subtotal,
        public mixed $errors,
        public ?string $approvalUrl,
        public ?string $orderUrl,
        public OrderActions $actions,
        public ?string $taskId,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'OrderDetailWithTask'),
            status: Hydrator::enum($data, 'status', 'OrderDetailWithTask', OrderStatus::class),
            customer: Hydrator::object($data, 'customer', 'OrderDetailWithTask', UserSummary::fromArray(...)),
            merchantId: Hydrator::string($data, 'merchant_id', 'OrderDetailWithTask'),
            leadId: Hydrator::nullableString($data, 'lead_id', 'OrderDetailWithTask'),
            loanId: Hydrator::nullableString($data, 'loan_id', 'OrderDetailWithTask'),
            purchaseOrder: Hydrator::nullableString($data, 'purchase_order', 'OrderDetailWithTask'),
            referenceId: Hydrator::nullableString($data, 'reference_id', 'OrderDetailWithTask'),
            alternateId: Hydrator::nullableString($data, 'alternate_id', 'OrderDetailWithTask'),
            serviceDate: Hydrator::nullableDate($data, 'service_date', 'OrderDetailWithTask'),
            tax: Hydrator::money($data, 'tax', 'OrderDetailWithTask'),
            shipping: Hydrator::money($data, 'shipping', 'OrderDetailWithTask'),
            discount: Hydrator::money($data, 'discount', 'OrderDetailWithTask'),
            fee: Hydrator::money($data, 'fee', 'OrderDetailWithTask'),
            total: Hydrator::money($data, 'total', 'OrderDetailWithTask'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'OrderDetailWithTask'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'OrderDetailWithTask'),
            dateApproved: Hydrator::nullableDateTime($data, 'date_approved', 'OrderDetailWithTask'),
            dateShipped: Hydrator::nullableDateTime($data, 'date_shipped', 'OrderDetailWithTask'),
            datePaid: Hydrator::nullableDateTime($data, 'date_paid', 'OrderDetailWithTask'),
            dateCancelled: Hydrator::nullableDateTime($data, 'date_cancelled', 'OrderDetailWithTask'),
            dateRefunded: Hydrator::nullableDateTime($data, 'date_refunded', 'OrderDetailWithTask'),
            items: Hydrator::objectList($data, 'items', 'OrderDetailWithTask', OrderItem::fromArray(...)),
            parts: Hydrator::objectList($data, 'parts', 'OrderDetailWithTask', OrderPart::fromArray(...)),
            subtotal: Hydrator::money($data, 'subtotal', 'OrderDetailWithTask'),
            errors: Hydrator::mixed($data, 'errors'),
            approvalUrl: Hydrator::nullableString($data, 'approval_url', 'OrderDetailWithTask'),
            orderUrl: Hydrator::nullableString($data, 'order_url', 'OrderDetailWithTask'),
            actions: Hydrator::object($data, 'actions', 'OrderDetailWithTask', OrderActions::fromArray(...)),
            taskId: Hydrator::nullableString($data, 'task_id', 'OrderDetailWithTask'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }

    /**
     * Hides $orderUrl from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'orderUrl' => Redact::value($this->orderUrl),
        ]);
    }
}
