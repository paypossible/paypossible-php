<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Where the offer is.
 *
 * - `offered`: Offered
 * - `otp_sent`: OTP Sent
 * - `otp_valid`: OTP Valid
 * - `applying`: Applying
 * - `applied`: Applied
 * - `error`: Error
 * - `existing`: Existing
 * Transitions (action: from → to):
 *
 * - `apply`: `offered`, `otp_valid` → `applying`
 * - `sdk_auth`: `existing` → `offered`
 * - `sdk_callback`: `offered` → `applied`
 * - `sdk_params`: `existing`, `offered` → `offered`
 * - `securepayment_debit_card`: `offered` → `offered`
 * - `send_otp`: `offered`, `otp_sent` → `otp_sent`
 * - `validate_otp`: `otp_sent` → `otp_valid`
 */
enum OfferStatus: string
{
    /** Offered */
    case Offered = 'offered';

    /** OTP Sent */
    case OtpSent = 'otp_sent';

    /** OTP Valid */
    case OtpValid = 'otp_valid';

    /** Applying */
    case Applying = 'applying';

    /** Applied */
    case Applied = 'applied';

    /** Error */
    case Error = 'error';

    /** Existing */
    case Existing = 'existing';
}
