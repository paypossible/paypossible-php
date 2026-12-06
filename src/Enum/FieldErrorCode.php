<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Why a field was rejected: stable, machine-readable. Branch on it rather than on the message. New codes may be added.
 *
 * - `required`: A required value is missing.
 * - `null`: The value may not be null.
 * - `blank`: The value may not be blank.
 * - `invalid`: The value is not valid for this field.
 * - `invalid_choice`: The value is not one of the field's choices.
 * - `max_length`: The text is too long.
 * - `min_length`: The text is too short.
 * - `max_items`: The list has too many items.
 * - `min_items`: The list has too few items.
 * - `max_value`: The number is too large.
 * - `min_value`: The number is too small.
 * - `max_digits`: The number has too many digits.
 * - `max_decimal_places`: The number has too many decimal places.
 * - `max_whole_digits`: The number has too many digits before the decimal point.
 * - `not_a_list`: A list was expected.
 * - `not_an_object`: An object was expected.
 * - `invalid_email`: Not a valid email address.
 * - `invalid_phone`: Not a valid phone number.
 * - `invalid_url`: Not a valid URL.
 * - `invalid_ip`: Not a valid IPv4 or IPv6 address.
 * - `invalid_timezone`: Not a known time zone.
 * - `invalid_cursor`: The pagination cursor is not valid (or not for this ordering).
 * - `invalid_reference`: The referenced object doesn't exist or can't be used by the caller.
 * - `one_of`: Only one of several alternative fields may be given.
 * - `need_one_of`: One of several alternative fields must be given.
 * - `future_date`: The date may not be in the future.
 * - `currency`: Only USD is supported.
 * - `whole_dollars`: The amount must be a whole number of dollars.
 * - `po_box`: The address may not be a P.O. box.
 * - `under_18`: The applicant must be 18 or older.
 * - `last_pay_date_future`: The last pay date must be today or earlier.
 * - `next_pay_date_past`: The next pay date must be in the future.
 * - `pay_date_order`: The last pay date must be before the next pay date.
 * - `pay_dates_too_close`: The pay dates are too close together for the pay frequency.
 * - `pay_dates_too_far`: The pay dates are too far apart for the pay frequency.
 * - `next_pay_date_too_far`: The next pay date is too far ahead for the pay frequency.
 * - `invalid_ssn`: Not a valid Social Security number (9 digits).
 * - `invalid_zip`: Not a valid ZIP code.
 * - `invalid_routing_number`: Not a valid bank routing number.
 * - `invalid_account_number`: Not a valid bank account number.
 * - `invalid_bin`: Not a valid debit card BIN.
 * - `invalid_card`: Not a valid card number.
 * - `invalid_cvv`: Not a valid card security code.
 * - `card_expired`: The card's expiration date has passed.
 * - `card_type`: The card must be a debit or credit card.
 * - `card_prepaid`: The card may not be prepaid.
 * - `email_taken`: A user is already registered with this email address.
 * - `email_other_account`: The email address belongs to another account.
 * - `username_taken`: The username is taken.
 * - `wrong_password`: The current password is wrong.
 * - `password_too_short`: The password is too short.
 * - `password_too_common`: The password is too common.
 * - `password_too_similar`: The password is too similar to the account's details.
 * - `password_entirely_numeric`: The password is entirely numeric.
 * - `account_failed`: An account couldn't be created for these details.
 * - `invalid_confirmation_key`: The email confirmation key is not valid.
 * - `invalid_credentials`: The username (or email address) and password don't match.
 * - `account_disabled`: The account is disabled.
 * - `token_expired`: The token has expired.
 * - `token_invalid`: The token can't be decoded or is not valid.
 * - `token_blacklisted`: The token has been revoked.
 * - `refresh_expired`: The token can no longer be refreshed.
 * - `user_not_found`: No user matches.
 * - `multiple_users`: More than one user matches.
 * - `invalid_otp_format`: The passcode is not in the expected format.
 * - `otp_length`: The passcode has the wrong number of characters for the lender.
 * - `otp_expired`: The passcode has expired or was already used.
 * - `otp_invalid`: The passcode is wrong.
 * - `otp_required`: The offer requires one-time passcode verification first.
 * - `must_agree`: The applicant must agree to the terms.
 * - `need_amount`: A cart, a product, or an amount and purpose is needed.
 * - `merchant_inactive`: The merchant is not active.
 * - `foreign_product`: The product doesn't belong to the merchant's business.
 * - `cart_total_range`: The cart's total is outside the allowed range.
 * - `unknown_item`: No item with this id in the cart or order.
 * - `offer_without_lead`: The offer was made for an order and can't be applied for.
 * - `program_unavailable`: The merchant no longer offers the lender's financing.
 * - `parts_required`: The lender needs the model and serial of each installed unit.
 * - `lender_rejected`: The lender rejected the value; the message is the lender's.
 */
enum FieldErrorCode: string
{
    /** A required value is missing. */
    case Required = 'required';

    /** The value may not be null. */
    case Null = 'null';

    /** The value may not be blank. */
    case Blank = 'blank';

    /** The value is not valid for this field. */
    case Invalid = 'invalid';

    /** The value is not one of the field's choices. */
    case InvalidChoice = 'invalid_choice';

    /** The text is too long. */
    case MaxLength = 'max_length';

    /** The text is too short. */
    case MinLength = 'min_length';

    /** The list has too many items. */
    case MaxItems = 'max_items';

    /** The list has too few items. */
    case MinItems = 'min_items';

    /** The number is too large. */
    case MaxValue = 'max_value';

    /** The number is too small. */
    case MinValue = 'min_value';

    /** The number has too many digits. */
    case MaxDigits = 'max_digits';

    /** The number has too many decimal places. */
    case MaxDecimalPlaces = 'max_decimal_places';

    /** The number has too many digits before the decimal point. */
    case MaxWholeDigits = 'max_whole_digits';

    /** A list was expected. */
    case NotAList = 'not_a_list';

    /** An object was expected. */
    case NotAnObject = 'not_an_object';

    /** Not a valid email address. */
    case InvalidEmail = 'invalid_email';

    /** Not a valid phone number. */
    case InvalidPhone = 'invalid_phone';

    /** Not a valid URL. */
    case InvalidUrl = 'invalid_url';

    /** Not a valid IPv4 or IPv6 address. */
    case InvalidIp = 'invalid_ip';

    /** Not a known time zone. */
    case InvalidTimezone = 'invalid_timezone';

    /** The pagination cursor is not valid (or not for this ordering). */
    case InvalidCursor = 'invalid_cursor';

    /** The referenced object doesn't exist or can't be used by the caller. */
    case InvalidReference = 'invalid_reference';

    /** Only one of several alternative fields may be given. */
    case OneOf = 'one_of';

    /** One of several alternative fields must be given. */
    case NeedOneOf = 'need_one_of';

    /** The date may not be in the future. */
    case FutureDate = 'future_date';

    /** Only USD is supported. */
    case Currency = 'currency';

    /** The amount must be a whole number of dollars. */
    case WholeDollars = 'whole_dollars';

    /** The address may not be a P.O. box. */
    case PoBox = 'po_box';

    /** The applicant must be 18 or older. */
    case Under18 = 'under_18';

    /** The last pay date must be today or earlier. */
    case LastPayDateFuture = 'last_pay_date_future';

    /** The next pay date must be in the future. */
    case NextPayDatePast = 'next_pay_date_past';

    /** The last pay date must be before the next pay date. */
    case PayDateOrder = 'pay_date_order';

    /** The pay dates are too close together for the pay frequency. */
    case PayDatesTooClose = 'pay_dates_too_close';

    /** The pay dates are too far apart for the pay frequency. */
    case PayDatesTooFar = 'pay_dates_too_far';

    /** The next pay date is too far ahead for the pay frequency. */
    case NextPayDateTooFar = 'next_pay_date_too_far';

    /** Not a valid Social Security number (9 digits). */
    case InvalidSsn = 'invalid_ssn';

    /** Not a valid ZIP code. */
    case InvalidZip = 'invalid_zip';

    /** Not a valid bank routing number. */
    case InvalidRoutingNumber = 'invalid_routing_number';

    /** Not a valid bank account number. */
    case InvalidAccountNumber = 'invalid_account_number';

    /** Not a valid debit card BIN. */
    case InvalidBin = 'invalid_bin';

    /** Not a valid card number. */
    case InvalidCard = 'invalid_card';

    /** Not a valid card security code. */
    case InvalidCvv = 'invalid_cvv';

    /** The card's expiration date has passed. */
    case CardExpired = 'card_expired';

    /** The card must be a debit or credit card. */
    case CardType = 'card_type';

    /** The card may not be prepaid. */
    case CardPrepaid = 'card_prepaid';

    /** A user is already registered with this email address. */
    case EmailTaken = 'email_taken';

    /** The email address belongs to another account. */
    case EmailOtherAccount = 'email_other_account';

    /** The username is taken. */
    case UsernameTaken = 'username_taken';

    /** The current password is wrong. */
    case WrongPassword = 'wrong_password';

    /** The password is too short. */
    case PasswordTooShort = 'password_too_short';

    /** The password is too common. */
    case PasswordTooCommon = 'password_too_common';

    /** The password is too similar to the account's details. */
    case PasswordTooSimilar = 'password_too_similar';

    /** The password is entirely numeric. */
    case PasswordEntirelyNumeric = 'password_entirely_numeric';

    /** An account couldn't be created for these details. */
    case AccountFailed = 'account_failed';

    /** The email confirmation key is not valid. */
    case InvalidConfirmationKey = 'invalid_confirmation_key';

    /** The username (or email address) and password don't match. */
    case InvalidCredentials = 'invalid_credentials';

    /** The account is disabled. */
    case AccountDisabled = 'account_disabled';

    /** The token has expired. */
    case TokenExpired = 'token_expired';

    /** The token can't be decoded or is not valid. */
    case TokenInvalid = 'token_invalid';

    /** The token has been revoked. */
    case TokenBlacklisted = 'token_blacklisted';

    /** The token can no longer be refreshed. */
    case RefreshExpired = 'refresh_expired';

    /** No user matches. */
    case UserNotFound = 'user_not_found';

    /** More than one user matches. */
    case MultipleUsers = 'multiple_users';

    /** The passcode is not in the expected format. */
    case InvalidOtpFormat = 'invalid_otp_format';

    /** The passcode has the wrong number of characters for the lender. */
    case OtpLength = 'otp_length';

    /** The passcode has expired or was already used. */
    case OtpExpired = 'otp_expired';

    /** The passcode is wrong. */
    case OtpInvalid = 'otp_invalid';

    /** The offer requires one-time passcode verification first. */
    case OtpRequired = 'otp_required';

    /** The applicant must agree to the terms. */
    case MustAgree = 'must_agree';

    /** A cart, a product, or an amount and purpose is needed. */
    case NeedAmount = 'need_amount';

    /** The merchant is not active. */
    case MerchantInactive = 'merchant_inactive';

    /** The product doesn't belong to the merchant's business. */
    case ForeignProduct = 'foreign_product';

    /** The cart's total is outside the allowed range. */
    case CartTotalRange = 'cart_total_range';

    /** No item with this id in the cart or order. */
    case UnknownItem = 'unknown_item';

    /** The offer was made for an order and can't be applied for. */
    case OfferWithoutLead = 'offer_without_lead';

    /** The merchant no longer offers the lender's financing. */
    case ProgramUnavailable = 'program_unavailable';

    /** The lender needs the model and serial of each installed unit. */
    case PartsRequired = 'parts_required';

    /** The lender rejected the value; the message is the lender's. */
    case LenderRejected = 'lender_rejected';
}
