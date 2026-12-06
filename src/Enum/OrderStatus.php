<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Where the order is.
 *
 * - `pending`: Pending
 * - `sent`: Sent to Customer
 * - `approving`: Approving
 * - `approved`: Approved
 * - `shipped`: Shipped
 * - `processing`: Processing
 * - `paid`: Paid
 * - `paid_merchant`: Paid Merchant
 * - `cancelling`: Cancelling
 * - `cancelled`: Cancelled
 * - `refunding`: Refunding
 * - `refunded`: Refunded
 * Transitions (action: from → to):
 *
 * - `approve`: `approving`, `sent` → `approving`
 * - `cancel`: `approved`, `approving`, `pending`, `sent`, `shipped` → `cancelling`
 * - `pay`: `pending`, `sent` → `processing`
 * - `process`: `approved`, `shipped` → `processing`
 * - `process_refund`: `refunding` → `refunded`
 * - `refund`: `paid`, `processing` → `refunding`
 * - `sdk_callback`: `approving`, `sent` → `approved`
 * - `sdk_params`: `approving`, `sent` → `approving`
 * - `send`: `pending`, `sent` → `sent`
 * - `settle_coveredcare`: `paid` → `paid`
 * - `ship`: `approved` → `shipped`
 * - `withdraw_coveredcare`: `refunding` → `refunding`
 */
enum OrderStatus: string
{
    /** Pending */
    case Pending = 'pending';

    /** Sent to Customer */
    case Sent = 'sent';

    /** Approving */
    case Approving = 'approving';

    /** Approved */
    case Approved = 'approved';

    /** Shipped */
    case Shipped = 'shipped';

    /** Processing */
    case Processing = 'processing';

    /** Paid */
    case Paid = 'paid';

    /** Paid Merchant */
    case PaidMerchant = 'paid_merchant';

    /** Cancelling */
    case Cancelling = 'cancelling';

    /** Cancelled */
    case Cancelled = 'cancelled';

    /** Refunding */
    case Refunding = 'refunding';

    /** Refunded */
    case Refunded = 'refunded';
}
