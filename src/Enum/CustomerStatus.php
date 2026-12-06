<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The business's payments verification status.
 *
 * - `deactivated`: Deactivated
 * - `document`: Needs Verification Document
 * - `retry`: Retry Verification
 * - `suspended`: Suspended
 * - `unverified`: Unverified
 * - `verified`: Verified
 */
enum CustomerStatus: string
{
    /** Deactivated */
    case Deactivated = 'deactivated';

    /** Needs Verification Document */
    case Document = 'document';

    /** Retry Verification */
    case Retry = 'retry';

    /** Suspended */
    case Suspended = 'suspended';

    /** Unverified */
    case Unverified = 'unverified';

    /** Verified */
    case Verified = 'verified';
}
