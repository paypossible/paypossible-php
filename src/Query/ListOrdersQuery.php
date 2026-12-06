<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\OrdersOrdering;
use PayPossible\Enum\OrderStatus;

/**
 * Filters, ordering and paging for listOrders (`GET /api/v2/orders`).
 */
final readonly class ListOrdersQuery
{
    /**
     * @param list<OrderStatus|string>|null $status Only orders with these statuses. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $lead Only orders from these leads. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $loan Only orders paid by these loans. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchant Only orders at these merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchantCode Only orders at merchants with these codes. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $business Only orders at these businesses' merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $user Only orders of customers with these usernames. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $referenceId Only orders with these references. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $alternateId Only orders with these alternate references. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $shopifyId Only orders with these Shopify ids. Repeat the parameter to match any of several values (up to 50).
     * @param DateTimeInterface|string|null $dateCreatedGte Only results created at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results created before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateApprovedGte Only results approved at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateApprovedLt Only results approved before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateShippedGte Only results shipped at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateShippedLt Only results shipped before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $datePaidGte Only results paid at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $datePaidLt Only results paid before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCancelledGte Only results cancelled at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCancelledLt Only results cancelled before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateRefundedGte Only results refunded at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateRefundedLt Only results refunded before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?OrdersOrdering $ordering Sort order: `-date_created` (default), `date_created`, `-date_updated`, `date_updated`, `-total`, `total`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $status = null,
        public ?array $lead = null,
        public ?array $loan = null,
        public ?array $merchant = null,
        public ?array $merchantCode = null,
        public ?array $business = null,
        public ?array $user = null,
        public ?array $referenceId = null,
        public ?array $alternateId = null,
        public ?array $shopifyId = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public DateTimeInterface|string|null $dateApprovedGte = null,
        public DateTimeInterface|string|null $dateApprovedLt = null,
        public DateTimeInterface|string|null $dateShippedGte = null,
        public DateTimeInterface|string|null $dateShippedLt = null,
        public DateTimeInterface|string|null $datePaidGte = null,
        public DateTimeInterface|string|null $datePaidLt = null,
        public DateTimeInterface|string|null $dateCancelledGte = null,
        public DateTimeInterface|string|null $dateCancelledLt = null,
        public DateTimeInterface|string|null $dateRefundedGte = null,
        public DateTimeInterface|string|null $dateRefundedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?OrdersOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'lead' => $this->lead,
            'loan' => $this->loan,
            'merchant' => $this->merchant,
            'merchant_code' => $this->merchantCode,
            'business' => $this->business,
            'user' => $this->user,
            'reference_id' => $this->referenceId,
            'alternate_id' => $this->alternateId,
            'shopify_id' => $this->shopifyId,
            'date_created__gte' => $this->dateCreatedGte,
            'date_created__lt' => $this->dateCreatedLt,
            'date_updated__gte' => $this->dateUpdatedGte,
            'date_updated__lt' => $this->dateUpdatedLt,
            'date_approved__gte' => $this->dateApprovedGte,
            'date_approved__lt' => $this->dateApprovedLt,
            'date_shipped__gte' => $this->dateShippedGte,
            'date_shipped__lt' => $this->dateShippedLt,
            'date_paid__gte' => $this->datePaidGte,
            'date_paid__lt' => $this->datePaidLt,
            'date_cancelled__gte' => $this->dateCancelledGte,
            'date_cancelled__lt' => $this->dateCancelledLt,
            'date_refunded__gte' => $this->dateRefundedGte,
            'date_refunded__lt' => $this->dateRefundedLt,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
