<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Where the passcode is in its lifecycle.
 *
 * - `pending`: Sent and awaiting verification.
 * - `correct`: Verified with the right code.
 * - `incorrect`: The last code submitted was wrong.
 * - `approved`: Verified; a token was issued.
 * - `cancelled`: Cancelled by the provider.
 * - `expired`: Not verified within 10 minutes; request a new passcode.
 */
enum OneTimePasscodeStatus: string
{
    /** Sent and awaiting verification. */
    case Pending = 'pending';

    /** Verified with the right code. */
    case Correct = 'correct';

    /** The last code submitted was wrong. */
    case Incorrect = 'incorrect';

    /** Verified; a token was issued. */
    case Approved = 'approved';

    /** Cancelled by the provider. */
    case Cancelled = 'cancelled';

    /** Not verified within 10 minutes; request a new passcode. */
    case Expired = 'expired';
}
