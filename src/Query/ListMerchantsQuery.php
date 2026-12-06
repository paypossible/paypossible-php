<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\LoanPurpose;
use PayPossible\Enum\MerchantsOrdering;

/**
 * Filters, ordering and paging for listMerchants (`GET /api/v2/merchants`).
 */
final readonly class ListMerchantsQuery
{
    /**
     * @param list<string>|null $business Only merchants of these businesses. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $classification Only merchants with these classification ids. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $code Only merchants with these codes. Repeat the parameter to match any of several values (up to 50).
     * @param list<LoanPurpose|string>|null $loanType Only merchants with these default financing purposes. Repeat the parameter to match any of several values (up to 50).
     * @param DateTimeInterface|string|null $dateCreatedGte Only results created at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results created before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?MerchantsOrdering $ordering Sort order: `-date_created` (default), `date_created`, `name`, `-name`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $business = null,
        public ?array $classification = null,
        public ?array $code = null,
        public ?array $loanType = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?MerchantsOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'business' => $this->business,
            'classification' => $this->classification,
            'code' => $this->code,
            'loan_type' => $this->loanType,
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
