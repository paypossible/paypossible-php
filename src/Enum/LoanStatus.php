<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Where the loan is.
 *
 * - `pending`: Pending
 * - `applied`: Applied
 * - `customer`: Customer Action Needed
 * - `review`: Lender Review
 * - `approved`: Approved
 * - `funded`: Funded
 * - `not_funded`: Not Funded
 * - `declined`: Declined
 * Transitions (action: from → to):
 *
 * - `sdk_callback`: `customer` → `approved`
 * - `sdk_params`: `customer` → `approved`
 * - `sync_loan`: `customer` → `approved`
 */
enum LoanStatus: string
{
    /** Pending */
    case Pending = 'pending';

    /** Applied */
    case Applied = 'applied';

    /** Customer Action Needed */
    case Customer = 'customer';

    /** Lender Review */
    case Review = 'review';

    /** Approved */
    case Approved = 'approved';

    /** Funded */
    case Funded = 'funded';

    /** Not Funded */
    case NotFunded = 'not_funded';

    /** Declined */
    case Declined = 'declined';
}
