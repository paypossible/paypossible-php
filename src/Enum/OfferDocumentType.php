<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Kind of offer document.
 *
 * - `application_disclosure`: Application Disclosure
 * - `arbitration`: Arbitration Provision
 * - `cardholder_agreement`: Cardholder Agreement
 * - `electronic_disclosure`: Consent to Electronic Disclosure
 * - `footer_text`: Footer Text
 * - `identity_verification`: Verification of Identity Disclosure
 * - `payment_authorization`: Payment Authorization
 * - `prequal_consent`: Pre-Qualification Consent
 * - `privacy_policy`: Privacy Policy
 * - `service_agreement`: Service Agreement
 * - `tcpa`: TCPA Consent
 * - `terms_and_conditions`: Terms & Conditions
 */
enum OfferDocumentType: string
{
    /** Application Disclosure */
    case ApplicationDisclosure = 'application_disclosure';

    /** Arbitration Provision */
    case Arbitration = 'arbitration';

    /** Cardholder Agreement */
    case CardholderAgreement = 'cardholder_agreement';

    /** Consent to Electronic Disclosure */
    case ElectronicDisclosure = 'electronic_disclosure';

    /** Footer Text */
    case FooterText = 'footer_text';

    /** Verification of Identity Disclosure */
    case IdentityVerification = 'identity_verification';

    /** Payment Authorization */
    case PaymentAuthorization = 'payment_authorization';

    /** Pre-Qualification Consent */
    case PrequalConsent = 'prequal_consent';

    /** Privacy Policy */
    case PrivacyPolicy = 'privacy_policy';

    /** Service Agreement */
    case ServiceAgreement = 'service_agreement';

    /** TCPA Consent */
    case Tcpa = 'tcpa';

    /** Terms & Conditions */
    case TermsAndConditions = 'terms_and_conditions';
}
