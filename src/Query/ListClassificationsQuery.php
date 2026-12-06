<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use PayPossible\Enum\ClassificationsOrdering;

/**
 * Filters, ordering and paging for listClassifications (`GET /api/v2/classifications`).
 */
final readonly class ListClassificationsQuery
{
    /**
     * @param list<string>|null $parent Only subcategories of these categories. Repeat the parameter to match any of several values (up to 50).
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?ClassificationsOrdering $ordering Sort order: `name` (default). A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $parent = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?ClassificationsOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'parent' => $this->parent,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
