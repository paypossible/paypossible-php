<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\TransfersOrdering;
use PayPossible\Enum\TransferStatus;

/**
 * Filters, ordering and paging for listTransfers (`GET /api/v2/transfers`).
 */
final readonly class ListTransfersQuery
{
    /**
     * @param list<TransferStatus|string>|null $status Only transfers with these statuses. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $order Only transfers for these orders. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $parent Only parts of these transfers. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $source Only transfers from these funding sources. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $destination Only transfers to these funding sources. Repeat the parameter to match any of several values (up to 50).
     * @param DateTimeInterface|string|null $dateCreatedGte Only results created at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results created before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?TransfersOrdering $ordering Sort order: `-date_created` (default), `date_created`, `-amount`, `amount`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $status = null,
        public ?array $order = null,
        public ?array $parent = null,
        public ?array $source = null,
        public ?array $destination = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?TransfersOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'order' => $this->order,
            'parent' => $this->parent,
            'source' => $this->source,
            'destination' => $this->destination,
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
