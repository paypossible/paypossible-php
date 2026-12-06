<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Sort orders for listTransfers.
 */
enum TransfersOrdering: string
{
    case DateCreatedDesc = '-date_created';
    case DateCreatedAsc = 'date_created';
    case AmountDesc = '-amount';
    case AmountAsc = 'amount';
}
