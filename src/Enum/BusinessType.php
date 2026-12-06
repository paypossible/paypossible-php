<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The business's legal structure.
 *
 * - `corporation`: Corporation
 * - `llc`: LLC
 * - `partnership`: Partnership
 * - `soleProprietorship`: Sole Proprietorship
 */
enum BusinessType: string
{
    /** Corporation */
    case Corporation = 'corporation';

    /** LLC */
    case Llc = 'llc';

    /** Partnership */
    case Partnership = 'partnership';

    /** Sole Proprietorship */
    case SoleProprietorship = 'soleProprietorship';
}
