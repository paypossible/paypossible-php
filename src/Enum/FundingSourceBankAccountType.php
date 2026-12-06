<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The kind of bank account.
 *
 * - `checking`: Checking
 * - `savings`: Savings
 */
enum FundingSourceBankAccountType: string
{
    /** Checking */
    case Checking = 'checking';

    /** Savings */
    case Savings = 'savings';
}
