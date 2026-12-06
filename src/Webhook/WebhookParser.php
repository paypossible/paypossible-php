<?php

declare(strict_types=1);

namespace PayPossible\Webhook;

use JsonException;
use PayPossible\Enum\LeadStatus;
use PayPossible\Enum\LoanStatus;
use PayPossible\Enum\OrderStatus;
use PayPossible\Enum\WebhookType;
use PayPossible\Exception\InvalidWebhookException;
use PayPossible\Exception\UnexpectedResponseException;
use PayPossible\Http\JsonEncoder;
use PayPossible\Model\StatusWebhook;

/**
 * Reads the `statusChanged` webhook PayPossible POSTs to a lead's
 * `callback_url`.
 *
 *     $change = WebhookParser::parse(file_get_contents('php://input'));
 *     if ($change->isOrder() && $change->status === OrderStatus::Approved) { … }
 *
 * Answer with any 2xx status quickly: the request times out after 5
 * seconds, and a failed delivery is retried. Webhooks aren't signed, so
 * fetch the object with your credentials and act on that, not on the body.
 */
final class WebhookParser
{
    /**
     * @throws InvalidWebhookException when the body isn't a status webhook
     */
    public static function parse(string $body): StatusChange
    {
        try {
            $data = JsonEncoder::decode($body);
        } catch (JsonException $e) {
            throw new InvalidWebhookException('The webhook body is not valid JSON.', 0, $e);
        }

        if (!is_array($data) || ($data !== [] && array_is_list($data))) {
            throw new InvalidWebhookException('The webhook body is not a JSON object.');
        }

        return self::fromArray($data);
    }

    /**
     * @param array<mixed> $data the decoded webhook body
     *
     * @throws InvalidWebhookException when the data isn't a status webhook
     */
    public static function fromArray(array $data): StatusChange
    {
        try {
            $payload = StatusWebhook::fromArray($data);
        } catch (UnexpectedResponseException $e) {
            throw new InvalidWebhookException('Invalid webhook: ' . $e->getMessage(), 0, $e);
        }

        return new StatusChange(
            $payload->type,
            $payload->id,
            self::status($payload->type, $payload->status),
            $payload->referenceId,
            $payload,
        );
    }

    private static function status(WebhookType|string $type, string $status): LeadStatus|LoanStatus|OrderStatus|string
    {
        return match ($type) {
            WebhookType::Lead => LeadStatus::tryFrom($status),
            WebhookType::Loan => LoanStatus::tryFrom($status),
            WebhookType::Order => OrderStatus::tryFrom($status),
            default => null,
        } ?? $status;
    }
}
