<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * How often the applicant is paid.
 *
 * - `weekly`: Weekly
 * - `biweekly`: Bi-Weekly
 * - `twice_monthly`: Twice Monthly
 * - `monthly`: Monthly
 * - `other`: Other
 */
enum PayrollFrequency: string
{
    /** Weekly */
    case Weekly = 'weekly';

    /** Bi-Weekly */
    case Biweekly = 'biweekly';

    /** Twice Monthly */
    case TwiceMonthly = 'twice_monthly';

    /** Monthly */
    case Monthly = 'monthly';

    /** Other */
    case Other = 'other';
}
