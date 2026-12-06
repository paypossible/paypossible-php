<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\WebhookType;
use PayPossible\Support\Hydrator;

/**
 * Sent to a lead's `callback_url` when the lead, or one of its loans or
 * orders, changes status.
 */
final readonly class StatusWebhook
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['type', 'id', 'status', 'reference_id'];

    /**
     * @param WebhookType|string $type What changed.
     * @param string $id The lead's, loan's or order's `id`; fetch it with getLead, getLoan or getOrder for the details.
     * @param string $status Its status: a `LeadStatus`, `LoanStatus` or `OrderStatus` value, per `type`.
     * @param ?string $referenceId Orders only: the merchant's order reference (the order's `reference_id`), which may be null. Not sent for leads and loans.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public WebhookType|string $type,
        public string $id,
        public string $status,
        public ?string $referenceId,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::enum($data, 'type', 'StatusWebhook', WebhookType::class),
            id: Hydrator::string($data, 'id', 'StatusWebhook'),
            status: Hydrator::string($data, 'status', 'StatusWebhook'),
            referenceId: Hydrator::nullableString($data, 'reference_id', 'StatusWebhook'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
