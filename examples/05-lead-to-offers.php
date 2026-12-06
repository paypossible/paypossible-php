<?php

declare(strict_types=1);

/*
 * Creates an application, asks the merchant's lenders for offers, waits for
 * them, and lists what came back. This creates real records: run it against
 * staging.
 *
 *   PAYPOSSIBLE_TOKEN=... PAYPOSSIBLE_MERCHANT_CODE=ACME php examples/05-lead-to-offers.php
 */

namespace PayPossible\Examples;

use PayPossible\Enum\CreditScore;
use PayPossible\Enum\LoanPurpose;
use PayPossible\Exception\TaskTimeoutException;
use PayPossible\Exception\ValidationException;
use PayPossible\Query\ListOffersQuery;
use PayPossible\Request\AddressInput;
use PayPossible\Request\IncomeInput;
use PayPossible\Request\LeadCreate;
use PayPossible\Request\NewPersonalInput;
use PayPossible\Support\Money;

require __DIR__ . '/bootstrap.php';

$paypossible = client();

$lead = $paypossible->leads->create(new LeadCreate(
    personal: new NewPersonalInput(
        firstName: 'Ann',
        lastName: 'Example',
        email: sprintf('ann+%s@example.com', bin2hex(random_bytes(4))),
        phone: '5555550123',
        dob: '1990-01-31',
    ),
    merchantCode: env('PAYPOSSIBLE_MERCHANT_CODE'),
    amount: Money::dollars(2500),
    purpose: LoanPurpose::LargePurchases,
    creditScore: CreditScore::Good,
    agree: true,
    address: new AddressInput(street1: '1 Main St', city: 'Austin', state: 'TX', zip: '78701'),
    income: new IncomeInput(annualIncome: Money::dollars(60000)),
));
printf("Created lead %s (%s)\n", $lead->id, value($lead->status));

try {
    $pinged = $paypossible->leads->ping($lead->id);
} catch (ValidationException $e) {
    // The lenders need more fields: each path says which.
    echo "The application is incomplete:\n";
    foreach ($e->errors() as $path => $errors) {
        printf("- %s: %s\n", $path, $errors[0]->code);
    }
    exit(1);
}

try {
    $paypossible->tasks->wait($pinged->taskId, timeout: 120);
} catch (TaskTimeoutException $e) {
    printf("Lenders are still answering (task %s); check back later.\n", value($e->task->state));
    exit(1);
}

$lead = $paypossible->leads->get($lead->id);
printf("Lead is now %s\n", value($lead->status));

foreach ($paypossible->offers->list(new ListOffersQuery(lead: [$lead->id])) as $offer) {
    printf(
        "- %s: %s, %s APR, %s\n",
        $offer->originator->name,
        $offer->display->amount ?? '-',
        $offer->display->apr ?? '-',
        $offer->display->term ?? '-',
    );
}
