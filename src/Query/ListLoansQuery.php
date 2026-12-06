<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\LoansOrdering;
use PayPossible\Enum\LoanStatus;
use PayPossible\Enum\LoanType;

/**
 * Filters, ordering and paging for listLoans (`GET /api/v2/loans`).
 */
final readonly class ListLoansQuery
{
    /**
     * @param list<LoanStatus|string>|null $status Only loans with these statuses. Repeat the parameter to match any of several values (up to 50).
     * @param list<LoanType|string>|null $type Only loans of these kinds. Repeat the parameter to match any of several values (up to 50).
     * @param ?bool $isDelinquent Only delinquent (`true`) or current (`false`) loans.
     * @param ?bool $isLocked Only locked (`true`) or unlocked (`false`) loans.
     * @param list<string>|null $lead Only loans from these leads. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchant Only loans at these merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchantCode Only loans at merchants with these codes. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $business Only loans at these businesses' merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $user Only loans of borrowers with these usernames. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $originator Only loans from lenders with these keys. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $product Only loans for these products. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $parent Only parts of these loans. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $referenceId Only loans with these lender references. Repeat the parameter to match any of several values (up to 50).
     * @param DateTimeInterface|string|null $dateCreatedGte Only results created at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results created before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateApprovedGte Only results approved at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateApprovedLt Only results approved before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateFundedGte Only results funded at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateFundedLt Only results funded before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?LoansOrdering $ordering Sort order: `-date_created` (default), `date_created`, `-date_updated`, `date_updated`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $status = null,
        public ?array $type = null,
        public ?bool $isDelinquent = null,
        public ?bool $isLocked = null,
        public ?array $lead = null,
        public ?array $merchant = null,
        public ?array $merchantCode = null,
        public ?array $business = null,
        public ?array $user = null,
        public ?array $originator = null,
        public ?array $product = null,
        public ?array $parent = null,
        public ?array $referenceId = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public DateTimeInterface|string|null $dateApprovedGte = null,
        public DateTimeInterface|string|null $dateApprovedLt = null,
        public DateTimeInterface|string|null $dateFundedGte = null,
        public DateTimeInterface|string|null $dateFundedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?LoansOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'type' => $this->type,
            'is_delinquent' => $this->isDelinquent,
            'is_locked' => $this->isLocked,
            'lead' => $this->lead,
            'merchant' => $this->merchant,
            'merchant_code' => $this->merchantCode,
            'business' => $this->business,
            'user' => $this->user,
            'originator' => $this->originator,
            'product' => $this->product,
            'parent' => $this->parent,
            'reference_id' => $this->referenceId,
            'date_created__gte' => $this->dateCreatedGte,
            'date_created__lt' => $this->dateCreatedLt,
            'date_updated__gte' => $this->dateUpdatedGte,
            'date_updated__lt' => $this->dateUpdatedLt,
            'date_approved__gte' => $this->dateApprovedGte,
            'date_approved__lt' => $this->dateApprovedLt,
            'date_funded__gte' => $this->dateFundedGte,
            'date_funded__lt' => $this->dateFundedLt,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
