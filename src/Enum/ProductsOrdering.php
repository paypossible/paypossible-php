<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Sort orders for listProducts.
 */
enum ProductsOrdering: string
{
    case SortOrderAsc = 'sort_order';
    case SortOrderDesc = '-sort_order';
    case PriceAsc = 'price';
    case PriceDesc = '-price';
    case DescriptionAsc = 'description';
    case DateCreatedDesc = '-date_created';
}
