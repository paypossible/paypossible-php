<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\LoanPurpose;
use PayPossible\Enum\ProductsOrdering;

/**
 * Filters, ordering and paging for listProducts (`GET /api/v2/products`).
 */
final readonly class ListProductsQuery
{
    /**
     * @param list<string>|null $business Only products of these businesses. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchant Only products of these merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $category Only products in these categories. Repeat the parameter to match any of several values (up to 50).
     * @param list<LoanPurpose|string>|null $purpose Only products with these financing purposes. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $code Only products with these codes. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $sku Only products with these SKUs. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $upc Only products with these UPCs. Repeat the parameter to match any of several values (up to 50).
     * @param ?string $q Case-insensitive search: matches results whose `brand`, `description`, `sku` contains it.
     * @param DateTimeInterface|string|null $dateCreatedGte Only results added at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results added before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?ProductsOrdering $ordering Sort order: `sort_order` (default), `-sort_order`, `price`, `-price`, `description`, `-date_created`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $business = null,
        public ?array $merchant = null,
        public ?array $category = null,
        public ?array $purpose = null,
        public ?array $code = null,
        public ?array $sku = null,
        public ?array $upc = null,
        public ?string $q = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?ProductsOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'business' => $this->business,
            'merchant' => $this->merchant,
            'category' => $this->category,
            'purpose' => $this->purpose,
            'code' => $this->code,
            'sku' => $this->sku,
            'upc' => $this->upc,
            'q' => $this->q,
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
