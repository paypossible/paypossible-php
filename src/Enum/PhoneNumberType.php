<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The kind of line, when known (looked up when the number is added).
 *
 * - `landline`: Landline.
 * - `mobile`: Mobile; can receive text messages.
 * - `voip`: Internet phone service.
 * - ``: Not determined.
 */
enum PhoneNumberType: string
{
    /** Landline. */
    case Landline = 'landline';

    /** Mobile; can receive text messages. */
    case Mobile = 'mobile';

    /** Internet phone service. */
    case Voip = 'voip';

    /** Not determined. */
    case Undetermined = '';
}
