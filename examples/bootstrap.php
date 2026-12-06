<?php

declare(strict_types=1);

/*
 * Shared setup for the examples. Configure them with environment variables:
 *
 *   PAYPOSSIBLE_TOKEN          an API token (examples 01, 02, 05, 06, 08)
 *   PAYPOSSIBLE_BASE_URI       defaults to staging, https://app-staging.paypossible.com
 *   PAYPOSSIBLE_USERNAME       for 04 (JWT login)
 *   PAYPOSSIBLE_PASSWORD       for 04 (JWT login)
 *   PAYPOSSIBLE_MERCHANT_CODE  for 03 and 05
 *
 * The examples use Guzzle through PSR-18 discovery; any PSR-18 client works.
 */

namespace PayPossible\Examples;

use BackedEnum;
use PayPossible\Auth\Credentials;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\Environment;
use PayPossible\PayPossible;
use RuntimeException;

require dirname(__DIR__) . '/vendor/autoload.php';

function env(string $name, ?string $default = null): string
{
    $value = getenv($name);
    if ($value !== false && $value !== '') {
        return $value;
    }

    return $default ?? throw new RuntimeException(sprintf('Set the %s environment variable to run this example.', $name));
}

function options(): ClientOptions
{
    return new ClientOptions(
        env('PAYPOSSIBLE_BASE_URI', Environment::Staging->value),
        userAgent: 'paypossible-php-examples',
        maxRetries: 2,
    );
}

function client(?Credentials $credentials = null): PayPossible
{
    return new PayPossible($credentials ?? new TokenAuth(env('PAYPOSSIBLE_TOKEN')), options());
}

/**
 * An enum's value, or the raw string the API sent when this SDK version
 * doesn't know it yet.
 */
function value(BackedEnum|string|null $value): string
{
    return match (true) {
        $value === null => '-',
        $value instanceof BackedEnum => (string) $value->value,
        default => $value,
    };
}
