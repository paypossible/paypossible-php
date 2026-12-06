<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The kind of account. Business and ISO accounts act for merchants; consumers apply for financing.
 *
 * - `business`: Business
 * - `consumer`: Consumer
 * - `iso`: Channel Partner
 */
enum AccountType: string
{
    /** Business */
    case Business = 'business';

    /** Consumer */
    case Consumer = 'consumer';

    /** Channel Partner */
    case Iso = 'iso';
}
