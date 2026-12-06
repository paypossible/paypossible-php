<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * How the applicant would repay.
 *
 * - `ach`: ACH
 * - `check`: Certified Check
 */
enum PaymentMethod: string
{
    /** ACH */
    case Ach = 'ach';

    /** Certified Check */
    case Check = 'check';
}
