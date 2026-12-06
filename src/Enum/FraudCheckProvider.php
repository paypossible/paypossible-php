<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Device fingerprinting service.
 *
 * - `sentilink`: Sentilink Synthetic
 * - `sentilink_id_theft`: Sentilink ID Theft
 * - `seon`: SEON
 */
enum FraudCheckProvider: string
{
    /** Sentilink Synthetic */
    case Sentilink = 'sentilink';

    /** Sentilink ID Theft */
    case SentilinkIdTheft = 'sentilink_id_theft';

    /** SEON */
    case Seon = 'seon';
}
