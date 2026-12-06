<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\LoanType;
use PayPossible\Enum\OffersOrdering;
use PayPossible\Enum\OfferStatus;

/**
 * Filters, ordering and paging for listOffers (`GET /api/v2/offers`).
 */
final readonly class ListOffersQuery
{
    /**
     * @param list<OfferStatus|string>|null $status Only offers with these statuses. Repeat the parameter to match any of several values (up to 50).
     * @param list<LoanType|string>|null $loanType Only offers of these kinds. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $lead Only offers for these leads. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $loan Only offers that became these loans. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $order Only offers for these orders. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchant Only offers whose lead or order is at these merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $originator Only offers from lenders with these keys. Repeat the parameter to match any of several values (up to 50).
     * @param DateTimeInterface|string|null $dateCreatedGte Only results made at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results made before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?OffersOrdering $ordering Sort order: `-date_created` (default), `date_created`, `-date_updated`, `date_updated`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $status = null,
        public ?array $loanType = null,
        public ?array $lead = null,
        public ?array $loan = null,
        public ?array $order = null,
        public ?array $merchant = null,
        public ?array $originator = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?OffersOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'loan_type' => $this->loanType,
            'lead' => $this->lead,
            'loan' => $this->loan,
            'order' => $this->order,
            'merchant' => $this->merchant,
            'originator' => $this->originator,
            'date_created__gte' => $this->dateCreatedGte,
            'date_created__lt' => $this->dateCreatedLt,
            'date_updated__gte' => $this->dateUpdatedGte,
            'date_updated__lt' => $this->dateUpdatedLt,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
