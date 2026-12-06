<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The kind of funding source.
 *
 * - `bank`: Bank Account
 * - `balance`: PayPossible Balance
 * - `virtual`: Virtual Account
 */
enum FundingSourceType: string
{
    /** Bank Account */
    case Bank = 'bank';

    /** PayPossible Balance */
    case Balance = 'balance';

    /** Virtual Account */
    case Virtual = 'virtual';
}
