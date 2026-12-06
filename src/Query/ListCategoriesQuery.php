<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use PayPossible\Enum\CategoriesOrdering;

/**
 * Filters, ordering and paging for listCategories (`GET /api/v2/categories`).
 */
final readonly class ListCategoriesQuery
{
    /**
     * @param list<string>|null $business Only categories of these businesses. Repeat the parameter to match any of several values (up to 50).
     * @param ?string $q Case-insensitive search: matches results whose `name` contains it.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?CategoriesOrdering $ordering Sort order: `sort_order` (default), `-sort_order`, `name`, `-product_count`, `product_count`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $business = null,
        public ?string $q = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?CategoriesOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'business' => $this->business,
            'q' => $this->q,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
