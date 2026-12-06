<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * What kind of place the address is, when known.
 *
 * - `commercial`: A business address.
 * - `residential`: A home address.
 * - ``: Not determined.
 */
enum AddressType: string
{
    /** A business address. */
    case Commercial = 'commercial';

    /** A home address. */
    case Residential = 'residential';

    /** Not determined. */
    case Undetermined = '';
}
