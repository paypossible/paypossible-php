<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\PhoneNumberType;
use PayPossible\Enum\PhonesOrdering;

/**
 * Filters, ordering and paging for listPhones (`GET /api/v2/phones`).
 */
final readonly class ListPhonesQuery
{
    /**
     * @param list<PhoneNumberType|string>|null $type Only numbers of these kinds. Repeat the parameter to match any of several values (up to 50).
     * @param ?bool $verified Only verified (`true`) or unverified (`false`) numbers.
     * @param ?bool $primary Only primary (`true`) or non-primary (`false`) numbers.
     * @param ?string $q Case-insensitive search: matches results whose `number` contains it.
     * @param DateTimeInterface|string|null $dateAddedGte Only results added at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateAddedLt Only results added before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?PhonesOrdering $ordering Sort order: `-date_updated` (default), `date_updated`, `-date_added`, `date_added`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $type = null,
        public ?bool $verified = null,
        public ?bool $primary = null,
        public ?string $q = null,
        public DateTimeInterface|string|null $dateAddedGte = null,
        public DateTimeInterface|string|null $dateAddedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?PhonesOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'verified' => $this->verified,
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
