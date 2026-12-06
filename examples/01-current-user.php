<?php

declare(strict_types=1);

/*
 * Who am I? Reads the current user and the businesses they belong to.
 *
 *   PAYPOSSIBLE_TOKEN=... php examples/01-current-user.php
 */

namespace PayPossible\Examples;

require __DIR__ . '/bootstrap.php';

$paypossible = client();

$me = $paypossible->users->me();
printf("Logged in as %s (%s account)\n", $me->username, value($me->settings->accountType));

foreach ($paypossible->businesses->list() as $business) {
    printf("- business %s: %s (%s)\n", $business->id, $business->name, value($business->status));
}
