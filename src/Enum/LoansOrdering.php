<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Sort orders for listLoans.
 */
enum LoansOrdering: string
{
    case DateCreatedDesc = '-date_created';
    case DateCreatedAsc = 'date_created';
    case DateUpdatedDesc = '-date_updated';
    case DateUpdatedAsc = 'date_updated';
}
