<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\AccountLockedException;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\BadRequestException;
use PayPossible\Exception\NotFoundException;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\PermissionDeniedException;
use PayPossible\Exception\RateLimitedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\OTP as OTPModel;
use PayPossible\Model\OTPToken;
use PayPossible\Request\OTPCreate;
use PayPossible\Request\OTPVerify;

/**
 * The otp operations of the PayPossible API.
 */
final class Otp
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * Send a one-time passcode.
     *
     * #### Who can call
     *
     * Anonymous callers only: a request with credentials gets 403 `permission_denied`. The passcode endpoints share a limit of 5 requests a minute per client IP address.
     *
     * #### Behaviour
     *
     * Sends a 6-digit passcode to a consumer account's email address or phone (by text message). Send exactly one of `email` or `phone`; it must belong to exactly one consumer account. Business and ISO accounts are reported as not found. Use the returned `id` to verify the passcode.
     *
     * #### Side effects
     *
     * Sends the passcode to the email address, or by text message (SMS) to the phone, which can take a few seconds; a delivery failure is a 500. Records the request with the caller's IP address and its location.
     *
     * #### Idempotency
     *
     * Not idempotent: each call sends a passcode. While an earlier passcode to the same destination is unexpired, the same code is sent again.
     *
     * `POST /api/v2/otp` (createOtp)
     *
     * @param OTPCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws RateLimitedException `throttled`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function create(OTPCreate|array $body = []): OTPModel
    {
        return OTPModel::fromArray($this->transport->request('POST', '/api/v2/otp', body: $body)->object());
    }

    /**
     * Get a one-time passcode's status.
     *
     * #### Who can call
     *
     * Anonymous callers only: a request with credentials gets 403 `permission_denied`. The passcode endpoints share a limit of 5 requests a minute per client IP address.
     *
     * #### Behaviour
     *
     * Only passcodes requested in the last hour can be read or verified; older ones are reported as not found. A passcode that isn't verified within 10 minutes expires.
     *
     * #### Side effects
     *
     * Marks passcodes older than 10 minutes as expired.
     *
     * #### Idempotency
     *
     * Safe to repeat.
     *
     * `GET /api/v2/otp/{id}` (getOtp)
     *
     * @throws AuthenticationException `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws RateLimitedException `throttled`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): OTPModel
    {
        return OTPModel::fromArray($this->transport->request('GET', Path::expand('/api/v2/otp/{id}', ['id' => $id]))->object());
    }

    /**
     * Exchange a one-time passcode for a token.
     *
     * #### Who can call
     *
     * Anonymous callers only: a request with credentials gets 403 `permission_denied`. The passcode endpoints share a limit of 5 requests a minute per client IP address.
     *
     * #### Behaviour
     *
     * Only passcodes requested in the last hour can be read or verified; older ones are reported as not found. A passcode that isn't verified within 10 minutes expires. Checks the code and, if it is right, marks the passcode's email address or phone as verified and returns a JWT for its user. A passcode that is no longer pending fails with `otp_expired` on `code`; a wrong code fails with `otp_invalid`.
     *
     * #### Side effects
     *
     * Updates the passcode's status, and on success verifies the email address or phone number it was sent to.
     *
     * #### Idempotency
     *
     * Not idempotent: a passcode can be verified once. Repeating a successful call fails with `Code has expired.`.
     *
     * `POST /api/v2/otp/{id}/verify` (verifyOtp)
     *
     * @param OTPVerify|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws RateLimitedException `throttled`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function verify(string $id, OTPVerify|array $body): OTPToken
    {
        return OTPToken::fromArray($this->transport->request('POST', Path::expand('/api/v2/otp/{id}/verify', ['id' => $id]), body: $body)->object());
    }
}
