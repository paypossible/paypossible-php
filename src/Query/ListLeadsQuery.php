<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Query;

use DateTimeInterface;
use PayPossible\Enum\CreditScore;
use PayPossible\Enum\LeadChannel;
use PayPossible\Enum\LeadsOrdering;
use PayPossible\Enum\LeadStatus;
use PayPossible\Enum\LoanPurpose;

/**
 * Filters, ordering and paging for listLeads (`GET /api/v2/leads`).
 */
final readonly class ListLeadsQuery
{
    /**
     * @param list<LeadStatus|string>|null $status Only leads with these statuses. Repeat the parameter to match any of several values (up to 50).
     * @param list<LoanPurpose|string>|null $purpose Only leads for these purposes. Repeat the parameter to match any of several values (up to 50).
     * @param list<CreditScore|string>|null $creditScore Only leads with these credit bands. Repeat the parameter to match any of several values (up to 50).
     * @param list<LeadChannel|string>|null $channel Only leads from these platforms. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchant Only leads at these merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $merchantCode Only leads at merchants with these codes. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $business Only leads at these businesses' merchants. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $user Only leads of applicants with these usernames. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $cart Only leads for these carts. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $product Only leads for these products. Repeat the parameter to match any of several values (up to 50).
     * @param list<string>|null $code Only leads with these codes. Repeat the parameter to match any of several values (up to 50).
     * @param DateTimeInterface|string|null $dateCreatedGte Only results created at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateCreatedLt Only results created before this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedGte Only results updated at or after this ISO 8601 date or datetime.
     * @param DateTimeInterface|string|null $dateUpdatedLt Only results updated before this ISO 8601 date or datetime.
     * @param ?string $cursor Opaque cursor from a previous page's `next` or `previous` link. Omit it for the first page.
     * @param ?int $pageSize Results per page, 50 by default. Values are clamped to 1–100.
     * @param ?LeadsOrdering $ordering Sort order: `-date_created` (default), `date_created`, `-date_updated`, `date_updated`. A cursor only works with the ordering it was issued for.
     * @param ?bool $count Include `count`, the number of matching results, on the first page (ignored with a cursor). Counted up to 10,000; above that `count` is 10000 and `count_capped` is true. Takes extra time on large lists, more with filters: ask only when you need a total.
     */
    public function __construct(
        public ?array $status = null,
        public ?array $purpose = null,
        public ?array $creditScore = null,
        public ?array $channel = null,
        public ?array $merchant = null,
        public ?array $merchantCode = null,
        public ?array $business = null,
        public ?array $user = null,
        public ?array $cart = null,
        public ?array $product = null,
        public ?array $code = null,
        public DateTimeInterface|string|null $dateCreatedGte = null,
        public DateTimeInterface|string|null $dateCreatedLt = null,
        public DateTimeInterface|string|null $dateUpdatedGte = null,
        public DateTimeInterface|string|null $dateUpdatedLt = null,
        public ?string $cursor = null,
        public ?int $pageSize = null,
        public ?LeadsOrdering $ordering = null,
        public ?bool $count = null,
    ) {}

    /**
     * @return array<string, mixed> query parameters; null values are not sent
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'purpose' => $this->purpose,
            'credit_score' => $this->creditScore,
            'channel' => $this->channel,
            'merchant' => $this->merchant,
            'merchant_code' => $this->merchantCode,
            'business' => $this->business,
            'user' => $this->user,
            'cart' => $this->cart,
            'product' => $this->product,
            'code' => $this->code,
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
