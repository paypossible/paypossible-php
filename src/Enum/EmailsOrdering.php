<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Sort orders for listEmails.
 */
enum EmailsOrdering: string
{
    case EmailAsc = 'email';
    case EmailDesc = '-email';
}
