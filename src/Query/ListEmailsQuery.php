<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use PayPossible\Enum\EmailsOrdering;

/**
 * Filters, ordering and paging for listEmails (`GET /api/v2/emails`).
 */
final readonly class ListEmailsQuery
{
    /**
     * @param ?bool $verified Only verified (`true`) or unverified (`false`) addresses.
     * @param ?bool $primary Only primary (`true`) or non-primary (`false`) addresses.
     * @param ?string $q Case-insensitive search: matches results whose `email` contains it.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?EmailsOrdering $ordering Sort order: `email` (default), `-email`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?bool $verified = null,
        public ?bool $primary = null,
        public ?string $q = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?EmailsOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'verified' => $this->verified,
            'primary' => $this->primary,
            'q' => $this->q,
            'cursor' => $this->cursor,
            'page_size' => $this->pageSize,
            'ordering' => $this->ordering,
            'count' => $this->count,
        ];
    }
}
