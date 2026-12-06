<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Whether the applicant owns or rents.
 *
 * - `own_outright`: Own Outright
 * - `own_with_mortgage`: Own with Mortgage
 * - `rent`: Rent
 */
enum ResidenceStatus: string
{
    /** Own Outright */
    case OwnOutright = 'own_outright';

    /** Own with Mortgage */
    case OwnWithMortgage = 'own_with_mortgage';

    /** Rent */
    case Rent = 'rent';
}
