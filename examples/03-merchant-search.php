<?php

declare(strict_types=1);

/*
 * Looks up a merchant by its public code, without credentials, and shows
 * which application fields its lenders need.
 *
 *   PAYPOSSIBLE_MERCHANT_CODE=ACME php examples/03-merchant-search.php
 */

namespace PayPossible\Examples;

use PayPossible\Auth\Anonymous;
use PayPossible\Exception\NotFoundException;

require __DIR__ . '/bootstrap.php';

$code = env('PAYPOSSIBLE_MERCHANT_CODE');

try {
    $merchant = client(new Anonymous())->merchants->search($code);
} catch (NotFoundException) {
    printf("No merchant with the code %s.\n", $code);
    exit(1);
}

printf("%s (%s), business %s\n", $merchant->name, $merchant->code, $merchant->business->name);
printf("Financing for: %s\n", value($merchant->loanType));

if ($merchant->pingFields->isEmpty()) {
    echo "No active lending programs.\n";
} else {
    echo "To pre-qualify an applicant, send:\n";
    foreach ($merchant->pingFields->paths() as $path) {
        echo "- {$path}\n";
    }
    printf("SSN required: %s\n", $merchant->pingFields->requires('personal.ssn') ? 'yes' : 'no');
}
