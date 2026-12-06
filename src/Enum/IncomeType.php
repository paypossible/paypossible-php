<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Main source of income.
 *
 * - `Employment`: Employment
 * - `SelfEmployed`: Self-Employed
 * - `OtherNonTaxableIncome`: Other Non-Taxable Income
 */
enum IncomeType: string
{
    case Employment = 'Employment';

    /** Self-Employed */
    case SelfEmployed = 'SelfEmployed';

    /** Other Non-Taxable Income */
    case OtherNonTaxableIncome = 'OtherNonTaxableIncome';
}
