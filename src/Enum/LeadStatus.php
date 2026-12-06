<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Where the application is.
 *
 * - `initial`: Initial
 * - `pending`: Pending
 * - `processing`: Processing
 * - `approved`: Offers
 * - `declined`: No Offers
 * - `selected_offer`: Selected Offer
 * - `started_application`: Started Application
 * - `expired`: Expired
 * Transitions (action: from → to):
 *
 * - `copy`: `*` → `pending`
 * - `override_decline`: `declined` → `approved`
 * - `ping`: `pending` → `processing`
 * - `reapply`: `*` → `pending`
 */
enum LeadStatus: string
{
    /** Initial */
    case Initial = 'initial';

    /** Pending */
    case Pending = 'pending';

    /** Processing */
    case Processing = 'processing';

    /** Offers */
    case Approved = 'approved';

    /** No Offers */
    case Declined = 'declined';

    /** Selected Offer */
    case SelectedOffer = 'selected_offer';

    /** Started Application */
    case StartedApplication = 'started_application';

    /** Expired */
    case Expired = 'expired';
}
