<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * How the passcode was delivered.
 *
 * - `call`: Voice call.
 * - `email`: Email.
 * - `sms`: Text message.
 */
enum OneTimePasscodeChannel: string
{
    /** Voice call. */
    case Call = 'call';

    /** Email. */
    case Email = 'email';

    /** Text message. */
    case Sms = 'sms';
}
