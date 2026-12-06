<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\FundingSourceBankAccountType;
use PayPossible\Enum\FundingSourceStatus;
use PayPossible\Enum\SourcesOrdering;

/**
 * Filters, ordering and paging for listSources (`GET /api/v2/sources`).
 */
final readonly class ListSourcesQuery
{
    /**
     * @param list<FundingSourceStatus|string>|null $status Only sources with these verification statuses. Repeat the parameter to match any of several values (up to 50).
     * @param list<FundingSourceBankAccountType|string>|null $bankAccountType Only checking or savings accounts. Repeat the parameter to match any of several values (up to 50).
     * @param DateTimeInterface|string|null $dateCreatedGte Only results added at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results added before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?SourcesOrdering $ordering Sort order: `-date_created` (default), `date_created`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $status = null,
        public ?array $bankAccountType = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?SourcesOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'bank_account_type' => $this->bankAccountType,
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
