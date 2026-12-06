<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * How the lender sends the one-time passcode.
 *
 * - `mail`: By email.
 * - `phone`: By text message.
 */
enum OTPChannel: string
{
    /** By email. */
    case Mail = 'mail';

    /** By text message. */
    case Phone = 'phone';
}
