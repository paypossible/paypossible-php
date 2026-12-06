<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Sort orders for listCategories.
 */
enum CategoriesOrdering: string
{
    case SortOrderAsc = 'sort_order';
    case SortOrderDesc = '-sort_order';
    case NameAsc = 'name';
    case ProductCountDesc = '-product_count';
    case ProductCountAsc = 'product_count';
}
