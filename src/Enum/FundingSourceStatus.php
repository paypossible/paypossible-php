<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Whether the bank account has been verified.
 *
 * - `unverified`: Not yet verified; can't send funds.
 * - `verified`: Verified.
 */
enum FundingSourceStatus: string
{
    /** Not yet verified; can't send funds. */
    case Unverified = 'unverified';

    /** Verified. */
    case Verified = 'verified';
}
