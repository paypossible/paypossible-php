<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use PayPossible\Enum\BusinessUsersOrdering;

/**
 * Filters, ordering and paging for listBusinessUsers (`GET /api/v2/businesses/{id}/users`).
 */
final readonly class ListBusinessUsersQuery
{
    /**
     * @param ?bool $isAdmin Only administrators (`true`) or other members (`false`).
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?BusinessUsersOrdering $ordering Sort order: `username` (default), `-username`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?bool $isAdmin = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?BusinessUsersOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'is_admin' => $this->isAdmin,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
