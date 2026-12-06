<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * What changed.
 *
 * - `lead`: The lead itself.
 * - `loan`: A loan from one of the lead's offers.
 * - `order`: An order for one of the lead's loans.
 */
enum WebhookType: string
{
    /** The lead itself. */
    case Lead = 'lead';

    /** A loan from one of the lead's offers. */
    case Loan = 'loan';

    /** An order for one of the lead's loans. */
    case Order = 'order';
}
