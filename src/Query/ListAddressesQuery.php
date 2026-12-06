<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\AddressesOrdering;
use PayPossible\Enum\AddressType;
use PayPossible\Enum\USState;

/**
 * Filters, ordering and paging for listAddresses (`GET /api/v2/addresses`).
 */
final readonly class ListAddressesQuery
{
    /**
     * @param list<AddressType|string>|null $type Only addresses of these types. Repeat the parameter to match any of several values (up to 50).
     * @param list<USState|string>|null $state Only addresses in these states. Repeat the parameter to match any of several values (up to 50).
     * @param ?bool $primary Only primary (`true`) or non-primary (`false`) addresses.
     * @param ?string $q Case-insensitive search: matches results whose `street1`, `street2`, `city`, `state`, `zip` contains it.
     * @param DateTimeInterface|string|null $dateAddedGte Only results added at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateAddedLt Only results added before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?AddressesOrdering $ordering Sort order: `-date_updated` (default), `date_updated`, `-date_added`, `date_added`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $type = null,
        public ?array $state = null,
        public ?bool $primary = null,
        public ?string $q = null,
        public DateTimeInterface|string|null $dateAddedGte = null,
        public DateTimeInterface|string|null $dateAddedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?AddressesOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'state' => $this->state,
            'primary' => $this->primary,
            'q' => $this->q,
            'date_added__gte' => $this->dateAddedGte,
            'date_added__lt' => $this->dateAddedLt,
            'date_updated__gte' => $this->dateUpdatedGte,
            'date_updated__lt' => $this->dateUpdatedLt,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
