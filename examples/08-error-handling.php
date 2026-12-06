<?php

declare(strict_types=1);

/*
 * Handling errors: invalid input comes back as field errors with stable
 * codes; everything else as an exception class per status with a stable
 * error code. Branch on codes, never on messages.
 *
 *   PAYPOSSIBLE_TOKEN=... php examples/08-error-handling.php
 */

namespace PayPossible\Examples;

use PayPossible\Enum\ErrorCode;
use PayPossible\Enum\FieldErrorCode;
use PayPossible\Exception\ApiException;
use PayPossible\Exception\NotFoundException;
use PayPossible\Exception\RateLimitedException;
use PayPossible\Exception\TransportException;
use PayPossible\Exception\ValidationException;
use PayPossible\Request\PhoneNumberInput;

require __DIR__ . '/bootstrap.php';

$paypossible = client();

// 1. Invalid input: a 400 with field errors.
try {
    $paypossible->phones->validate(new PhoneNumberInput(''));
    echo "Unexpectedly valid.\n";
} catch (ValidationException $e) {
    foreach ($e->errors() as $path => $errors) {
        foreach ($errors as $error) {
            printf("Field %s: %s (\"%s\")\n", $path, $error->code, $error->message);
        }
    }
    if ($e->errors()->hasCode(FieldErrorCode::InvalidPhone, 'number')) {
        echo "-> ask the user to correct the phone number\n";
    }
}

// 2. Something that isn't there (or that you can't see): a 404.
try {
    $paypossible->leads->get('00000000-0000-4000-8000-000000000000');
} catch (NotFoundException $e) {
    printf("Not found: %s\n", $e->is(ErrorCode::NotFound) ? 'not_found' : $e->errorCode);
}

// 3. The general shape: catch narrow types first, then ApiException.
try {
    $paypossible->users->me();
    echo "Credentials work.\n";
} catch (RateLimitedException $e) {
    printf("Slow down; retry in %d seconds.\n", $e->retryAfter() ?? 60);
} catch (ApiException $e) {
    printf("API error %d %s: %s\n", $e->statusCode(), $e->errorCode ?? '-', $e->detail ?? '');
} catch (TransportException $e) {
    printf("Couldn't reach the API: %s\n", $e->getMessage());
}
