<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Employment status.
 *
 * - `employed`: Employed
 * - `military`: Military
 * - `not_employed`: Not Employed
 * - `retired`: Retired
 * - `self_employed`: Self-Employed
 * - `other`: Other
 */
enum EmploymentStatus: string
{
    /** Employed */
    case Employed = 'employed';

    /** Military */
    case Military = 'military';

    /** Not Employed */
    case NotEmployed = 'not_employed';

    /** Retired */
    case Retired = 'retired';

    /** Self-Employed */
    case SelfEmployed = 'self_employed';

    /** Other */
    case Other = 'other';
}
