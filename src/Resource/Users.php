<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\AccountLockedException;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\BadRequestException;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\PermissionDeniedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Transport;
use PayPossible\Model\Timezone;
use PayPossible\Model\UserDetail;
use PayPossible\Model\UserSettings;
use PayPossible\Request\PasswordInput;
use PayPossible\Request\SettingsInput;
use PayPossible\Request\SettingsReplace;
use PayPossible\Request\UserCreate;
use PayPossible\Request\UserReplace;
use PayPossible\Request\UserUpdate;

/**
 * The users operations of the PayPossible API.
 */
final class Users
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * Create a user account.
     *
     * #### Who can call
     *
     * Anyone, including anonymous callers (sign-up) and business users creating accounts for customers.
     *
     * #### Behaviour
     *
     * Creates a consumer account. The email address must not belong to another account. `password`, if sent, must satisfy the password rules. `account_type` can't be chosen; it is set by PayPossible.
     *
     * #### Side effects
     *
     * Creates the user, their settings and an unverified email address record, and sends a confirmation email to the address.
     *
     * #### Idempotency
     *
     * Not idempotent: repeating a successful call fails because the email address is then taken.
     *
     * `POST /api/v2/users` (createUser)
     *
     * @param UserCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function create(UserCreate|array $body): UserDetail
    {
        return UserDetail::fromArray($this->transport->request('POST', '/api/v2/users', body: $body)->object());
    }

    /**
     * Get the authenticated user.
     *
     * #### Who can call
     *
     * Any authenticated user, for their own account only.
     *
     * #### Behaviour
     *
     * Returns the caller's account and settings. Addresses, email addresses and phone numbers have their own endpoints.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/users/me` (getCurrentUser)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function me(): UserDetail
    {
        return UserDetail::fromArray($this->transport->request('GET', '/api/v2/users/me')->object());
    }

    /**
     * Replace the authenticated user's details.
     *
     * #### Who can call
     *
     * Any authenticated user, for their own account only.
     *
     * #### Behaviour
     *
     * Sets `email`, `first_name` and `last_name` (required) and, if sent, `username` and `password`. `username` must be unused and `email` must not belong to another account. Changing the password requires `current_password`, and invalidates the user's existing sessions (including the caller's, if session-authenticated); tokens stay valid.
     *
     * #### Side effects
     *
     * Updates the account. Changing `email` here doesn't add or verify an email address record; use the email endpoints for that.
     *
     * #### Idempotency
     *
     * Idempotent, except that changing the password twice needs the new current password.
     *
     * `PUT /api/v2/users/me` (replaceCurrentUser)
     *
     * @param UserReplace|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function replaceMe(UserReplace|array $body): UserDetail
    {
        return UserDetail::fromArray($this->transport->request('PUT', '/api/v2/users/me', body: $body)->object());
    }

    /**
     * Update the authenticated user's details.
     *
     * #### Who can call
     *
     * Any authenticated user, for their own account only.
     *
     * #### Behaviour
     *
     * Sets only the fields sent. `username` must be unused and `email` must not belong to another account. Changing the password requires `current_password`, and invalidates the user's existing sessions (including the caller's, if session-authenticated); tokens stay valid.
     *
     * #### Side effects
     *
     * Updates the account. Changing `email` here doesn't add or verify an email address record; use the email endpoints for that.
     *
     * #### Idempotency
     *
     * Idempotent, except that changing the password twice needs the new current password.
     *
     * `PATCH /api/v2/users/me` (updateCurrentUser)
     *
     * @param UserUpdate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function updateMe(UserUpdate|array $body = []): UserDetail
    {
        return UserDetail::fromArray($this->transport->request('PATCH', '/api/v2/users/me', body: $body)->object());
    }

    /**
     * Get the authenticated user's settings.
     *
     * #### Who can call
     *
     * Any authenticated user, for their own account only.
     *
     * #### Behaviour
     *
     * Returns the caller's account type, language and time zone.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/users/me/settings` (getUserSettings)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function settings(): UserSettings
    {
        return UserSettings::fromArray($this->transport->request('GET', '/api/v2/users/me/settings')->object());
    }

    /**
     * Replace the authenticated user's settings.
     *
     * #### Who can call
     *
     * Any authenticated user, for their own account only.
     *
     * #### Behaviour
     *
     * Sets `language` and `timezone`, both required. `account_type` is read-only. Time zones are IANA names (see `listTimezones`).
     *
     * #### Side effects
     *
     * Updates the settings, which localise the site and emails.
     *
     * #### Idempotency
     *
     * Idempotent.
     *
     * `PUT /api/v2/users/me/settings` (replaceUserSettings)
     *
     * @param SettingsReplace|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function replaceSettings(SettingsReplace|array $body): UserSettings
    {
        return UserSettings::fromArray($this->transport->request('PUT', '/api/v2/users/me/settings', body: $body)->object());
    }

    /**
     * Update the authenticated user's settings.
     *
     * #### Who can call
     *
     * Any authenticated user, for their own account only.
     *
     * #### Behaviour
     *
     * Sets only the fields sent. `account_type` is read-only. Time zones are IANA names (see `listTimezones`).
     *
     * #### Side effects
     *
     * Updates the settings, which localise the site and emails.
     *
     * #### Idempotency
     *
     * Idempotent.
     *
     * `PATCH /api/v2/users/me/settings` (updateUserSettings)
     *
     * @param SettingsInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function updateSettings(SettingsInput|array $body = []): UserSettings
    {
        return UserSettings::fromArray($this->transport->request('PATCH', '/api/v2/users/me/settings', body: $body)->object());
    }

    /**
     * List the time zones users can choose.
     *
     * #### Who can call
     *
     * Any authenticated user.
     *
     * #### Behaviour
     *
     * Returns every IANA time zone as `{name, label}`, in IANA order. The list doesn't change, so it isn't paginated.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/users/timezones` (listTimezones)
     *
     * @return list<Timezone>
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function timezones(): array
    {
        return array_map(Timezone::fromArray(...), $this->transport->request('GET', '/api/v2/users/timezones')->objects());
    }

    /**
     * Check a password against the password rules.
     *
     * #### Who can call
     *
     * Anyone, including anonymous callers.
     *
     * #### Behaviour
     *
     * Checks the password against the site's rules (length, similarity, common passwords, all-numeric) without storing it. Problems are reported as field errors on `password`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe to repeat.
     *
     * `POST /api/v2/users/validate-password` (validatePassword)
     *
     * @param PasswordInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function validatePassword(PasswordInput|array $body): void
    {
        $this->transport->request('POST', '/api/v2/users/validate-password', body: $body);
    }
}
