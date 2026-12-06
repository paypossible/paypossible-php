<?php

declare(strict_types=1);

/*
 * Creates an order, changes it, and sends it to the customer. This creates
 * real records: run it against staging.
 *
 *   PAYPOSSIBLE_TOKEN=... PAYPOSSIBLE_MERCHANT_CODE=ACME php examples/06-order-lifecycle.php
 */

namespace PayPossible\Examples;

use PayPossible\Exception\TransitionNotAllowedException;
use PayPossible\Request\CustomerInput;
use PayPossible\Request\OrderCreate;
use PayPossible\Request\OrderItemInput;
use PayPossible\Request\OrderUpdate;
use PayPossible\Support\Money;

require __DIR__ . '/bootstrap.php';

$paypossible = client();

$order = $paypossible->orders->create(new OrderCreate(
    items: [
        new OrderItemInput(description: 'Sofa', quantity: 1, price: Money::of('899.00')),
        new OrderItemInput(description: 'Delivery', quantity: 1, price: '49.99'),
    ],
    merchantCode: env('PAYPOSSIBLE_MERCHANT_CODE'),
    customer: new CustomerInput(email: 'ann@example.com', firstName: 'Ann', lastName: 'Example'),
    referenceId: 'PO-' . date('YmdHis'),
    tax: '74.16',
));
printf("Created order %s for %s (%s)\n", $order->id, $order->total, value($order->status));

// Fields left out are unchanged; null clears one. Here: set the purchase
// order, clear the reference, and keep everything else, items included.
$order = $paypossible->orders->update($order->id, new OrderUpdate(
    purchaseOrder: 'PO-1042',
    referenceId: null,
));
printf("Purchase order %s, reference %s\n", $order->purchaseOrder ?? '-', $order->referenceId ?? '(cleared)');

try {
    $order = $paypossible->orders->send($order->id);
    printf("Sent to the customer: %s\n", value($order->status));
} catch (TransitionNotAllowedException $e) {
    // Actions the order's state (or your role) doesn't allow are 403s.
    printf("Can't send this order now: %s\n", $e->detail);
}
