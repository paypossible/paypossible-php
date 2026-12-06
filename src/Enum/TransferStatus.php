<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Where the transfer is.
 *
 * - `cancelled`: Cancelled before it completed.
 * - `failed`: Failed; the funds didn't move.
 * - `pending`: Submitted and in progress.
 * - `processed`: Completed.
 * - `reclaimed`: Returned after completing.
 */
enum TransferStatus: string
{
    /** Cancelled before it completed. */
    case Cancelled = 'cancelled';

    /** Failed; the funds didn't move. */
    case Failed = 'failed';

    /** Submitted and in progress. */
    case Pending = 'pending';

    /** Completed. */
    case Processed = 'processed';

    /** Returned after completing. */
    case Reclaimed = 'reclaimed';
}
