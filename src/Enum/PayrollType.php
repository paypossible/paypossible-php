<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * How the applicant is paid.
 *
 * - `direct_deposit`: Direct Deposit
 * - `check`: Paper Check
 * - `cash`: Cash
 */
enum PayrollType: string
{
    /** Direct Deposit */
    case DirectDeposit = 'direct_deposit';

    /** Paper Check */
    case Check = 'check';

    /** Cash */
    case Cash = 'cash';
}
