<?php

declare(strict_types=1);

namespace PayPossible\Webhook;

use PayPossible\Enum\LeadStatus;
use PayPossible\Enum\LoanStatus;
use PayPossible\Enum\OrderStatus;
use PayPossible\Enum\WebhookType;
use PayPossible\Model\StatusWebhook;

/**
 * A lead, loan or order changed status, as told by a `statusChanged`
 * webhook, with its status typed by what changed.
 *
 * Webhooks aren't signed and may repeat or arrive out of order: treat one as
 * a prompt to fetch the object (getLead, getLoan or getOrder) and act on that.
 */
final readonly class StatusChange
{
    /**
     * @param WebhookType|string                         $type        what changed; a string for a type added after this SDK version
     * @param string                                     $id          the lead's, loan's or order's id
     * @param LeadStatus|LoanStatus|OrderStatus|string   $status      its status, from the enum for its type
     * @param ?string                                    $referenceId for orders, the merchant's order reference
     * @param StatusWebhook                              $payload     the webhook as received
     */
    public function __construct(
        public WebhookType|string $type,
        public string $id,
        public LeadStatus|LoanStatus|OrderStatus|string $status,
        public ?string $referenceId,
        public StatusWebhook $payload,
    ) {}

    public function isLead(): bool
    {
        return $this->type === WebhookType::Lead;
    }

    public function isLoan(): bool
    {
        return $this->type === WebhookType::Loan;
    }

    public function isOrder(): bool
    {
        return $this->type === WebhookType::Order;
    }
}
