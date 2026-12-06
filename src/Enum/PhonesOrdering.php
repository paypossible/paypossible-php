<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Sort orders for listPhones.
 */
enum PhonesOrdering: string
{
    case DateUpdatedDesc = '-date_updated';
    case DateUpdatedAsc = 'date_updated';
    case DateAddedDesc = '-date_added';
    case DateAddedAsc = 'date_added';
}
