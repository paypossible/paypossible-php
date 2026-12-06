<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Kind of residence.
 *
 * - `rent`: Rent
 * - `condo`: Condo
 * - `multi_unit`: Multi Unit
 * - `single_family`: Single Family
 * - `townhouse`: Townhouse
 */
enum ResidenceType: string
{
    /** Rent */
    case Rent = 'rent';

    /** Condo */
    case Condo = 'condo';

    /** Multi Unit */
    case MultiUnit = 'multi_unit';

    /** Single Family */
    case SingleFamily = 'single_family';

    /** Townhouse */
    case Townhouse = 'townhouse';
}
