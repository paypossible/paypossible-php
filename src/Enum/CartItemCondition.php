<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Condition of a cart item.
 *
 * - `new`: New
 * - `refurbished`: Refurbished
 * - `used`: Used
 */
enum CartItemCondition: string
{
    /** New */
    case New = 'new';

    /** Refurbished */
    case Refurbished = 'refurbished';

    /** Used */
    case Used = 'used';
}
