<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * A unit of time for terms and payment frequencies.
 *
 * - `day`: Day
 * - `week`: Week
 * - `bi-week`: Bi-Week
 * - `semi-month`: Semi-Month
 * - `month`: Month
 * - `year`: Year
 */
enum TermUnit: string
{
    /** Day */
    case Day = 'day';

    /** Week */
    case Week = 'week';

    /** Bi-Week */
    case BiWeek = 'bi-week';

    /** Semi-Month */
    case SemiMonth = 'semi-month';

    /** Month */
    case Month = 'month';

    /** Year */
    case Year = 'year';
}
