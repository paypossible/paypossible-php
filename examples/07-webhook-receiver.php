<?php

declare(strict_types=1);

/*
 * A minimal endpoint for the statusChanged webhook, for a lead's
 * callback_url. Try it locally:
 *
 *   php -S localhost:8080 examples/07-webhook-receiver.php
 *   curl -i localhost:8080 -d '{"type": "order", "id": "3c2b…", "reference_id": "PO-1042", "status": "approved"}'
 *
 * Webhooks aren't signed and may repeat or arrive out of order: answer
 * quickly, then fetch the object with your own credentials (e.g. in a queued
 * job) and act on that.
 */

namespace PayPossible\Examples;

use PayPossible\Enum\OrderStatus;
use PayPossible\Exception\InvalidWebhookException;
use PayPossible\Webhook\WebhookParser;

require __DIR__ . '/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');

    return;
}

try {
    $change = WebhookParser::parse((string) file_get_contents('php://input'));
} catch (InvalidWebhookException $e) {
    http_response_code(400);
    error_log('Ignored an invalid webhook: ' . $e->getMessage());

    return;
}

error_log(sprintf('%s %s is now %s', value($change->type), $change->id, value($change->status)));

if ($change->isOrder() && $change->status === OrderStatus::Approved) {
    // Queue a job that calls $paypossible->orders->get($change->id) and,
    // say, ships the order. Don't trust the webhook body itself.
    error_log(sprintf('Order %s (reference %s) is approved.', $change->id, $change->referenceId ?? '-'));
}

http_response_code(204);
