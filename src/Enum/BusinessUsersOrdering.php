<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Sort orders for listBusinessUsers.
 */
enum BusinessUsersOrdering: string
{
    case UsernameAsc = 'username';
    case UsernameDesc = '-username';
}
