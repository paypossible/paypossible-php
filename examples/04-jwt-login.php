<?php

declare(strict_types=1);

/*
 * Logs in with a username and password and uses the JWT, storing each
 * refreshed token so a later run can pick it up without logging in again.
 *
 *   PAYPOSSIBLE_USERNAME=... PAYPOSSIBLE_PASSWORD=... php examples/04-jwt-login.php
 */

namespace PayPossible\Examples;

use PayPossible\Auth\JwtAuth;
use PayPossible\Exception\AccountLockedException;
use PayPossible\Exception\ValidationException;

require __DIR__ . '/bootstrap.php';

$store = sys_get_temp_dir() . '/paypossible-example.jwt';
$save = static function (string $token) use ($store): void {
    file_put_contents($store, $token);
    chmod($store, 0o600);
};

$stored = is_readable($store) ? trim((string) file_get_contents($store)) : '';

try {
    $auth = $stored !== ''
        ? new JwtAuth($stored, options(), onRefresh: $save)
        : JwtAuth::login(env('PAYPOSSIBLE_USERNAME'), env('PAYPOSSIBLE_PASSWORD'), options(), onRefresh: $save);
} catch (ValidationException $e) {
    // Wrong credentials come back as a non-field error.
    printf("Login failed: %s\n", $e->errors()->first()->message ?? $e->getMessage());
    exit(1);
} catch (AccountLockedException) {
    echo "Too many failed logins; the account is locked for an hour.\n";
    exit(1);
}

$save($auth->token());

$me = client($auth)->users->me();
printf("Logged in as %s with a JWT (stored in %s)\n", $me->username, $store);

if ($auth->lastRefreshError() !== null) {
    // E.g. refresh_expired seven days after the login: log in again.
    printf("The token could not be refreshed: %s\n", $auth->lastRefreshError()->getMessage());
}
