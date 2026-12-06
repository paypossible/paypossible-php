<?php

declare(strict_types=1);

namespace PayPossible;

/**
 * The PayPossible API's hosted environments. Each value is the base URI.
 */
enum Environment: string
{
    case Production = 'https://app.paypossible.com';
    case Staging = 'https://app-staging.paypossible.com';
}
