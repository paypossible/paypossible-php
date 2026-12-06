<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The applicant's self-reported credit score band.
 *
 * - `excellent`: Excellent (720+)
 * - `good`: Good (660-719)
 * - `fair`: Fair (600-659)
 * - `poor`: Poor (<600)
 */
enum CreditScore: string
{
    /** Excellent (720+) */
    case Excellent = 'excellent';

    /** Good (660-719) */
    case Good = 'good';

    /** Fair (600-659) */
    case Fair = 'fair';

    /** Poor (<600) */
    case Poor = 'poor';
}
