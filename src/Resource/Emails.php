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
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Email;
use PayPossible\Query\ListEmailsQuery;
use PayPossible\Request\EmailConfirmationInput;
use PayPossible\Request\EmailCreate;
use PayPossible\Request\EmailInput;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The emails operations of the PayPossible API.
 */
final class Emails
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List email addresses.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: the caller's own records, and those of the ISO partners of the businesses the caller is a member of (as in v1). Applicants' details are on their leads, not here.
     *
     * #### Behaviour
     *
     * Lists visible email addresses.
     *
     * Ordering: `email` (default), `-email`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/emails` (listEmails)
     *
     * @param ?ListEmailsQuery $query filters, ordering and page size
     * @return Paginator<Email> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListEmailsQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/emails', query: ($query ?? new ListEmailsQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Email::fromArray(...)), Email::fromArray(...));
    }

    /**
     * Add an email address for the caller.
     *
     * #### Who can call
     *
     * Any authenticated user, for themselves.
     *
     * #### Behaviour
     *
     * Adds an unverified, non-primary address, stored lowercased. Use `sendEmailConfirmation` to verify it and `makeEmailPrimary` to make it primary.
     *
     * #### Side effects
     *
     * Creates the address. No email is sent.
     *
     * #### Idempotency
     *
     * Not idempotent: the caller can't add the same address twice.
     *
     * `POST /api/v2/emails` (createEmail)
     *
     * @param EmailCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function create(EmailCreate|array $body): Email
    {
        return Email::fromArray($this->transport->request('POST', '/api/v2/emails', body: $body)->object());
    }

    /**
     * Check that an email address is available.
     *
     * #### Who can call
     *
     * Anyone, including anonymous callers.
     *
     * #### Behaviour
     *
     * Checks the address is well formed and available: anonymous callers can't use a registered address, and a consumer can't use another account's. Returns the cleaned address.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe to repeat.
     *
     * `POST /api/v2/emails/validate` (validateEmail)
     *
     * @param EmailInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function validate(EmailInput|array $body): EmailInput
    {
        return EmailInput::fromArray($this->transport->request('POST', '/api/v2/emails/validate', body: $body)->object());
    }

    /**
     * Confirm an email address with its emailed key.
     *
     * #### Who can call
     *
     * Anyone, including anonymous callers: the key is the proof.
     *
     * #### Behaviour
     *
     * Verifies the address the key was sent for. An unknown or expired key fails with `invalid_confirmation_key` on `key`.
     *
     * #### Side effects
     *
     * Marks the address verified.
     *
     * #### Idempotency
     *
     * Idempotent while the key is valid.
     *
     * `POST /api/v2/emails/confirm` (confirmEmail)
     *
     * @param EmailConfirmationInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function confirm(EmailConfirmationInput|array $body): void
    {
        $this->transport->request('POST', '/api/v2/emails/confirm', body: $body);
    }

    /**
     * Get an email address.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: the caller's own records, and those of the ISO partners of the businesses the caller is a member of (as in v1). Applicants' details are on their leads, not here.
     *
     * #### Behaviour
     *
     * Returns a visible email address. If two visible users share it, the caller's own is returned.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/emails/{email}` (getEmail)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $email): Email
    {
        return Email::fromArray($this->transport->request('GET', Path::expand('/api/v2/emails/{email}', ['email' => $email]))->object());
    }

    /**
     * Make an email address the user's primary address.
     *
     * #### Who can call
     *
     * The record's owner, staff or a superuser; others who can see it get `permission_denied`.
     *
     * #### Behaviour
     *
     * Marks the address primary, unsets the owner's other primary address, and sets it as the account's email.
     *
     * #### Side effects
     *
     * Updates the owner's email addresses and account email.
     *
     * #### Idempotency
     *
     * Idempotent.
     *
     * `POST /api/v2/emails/{email}/make-primary` (makeEmailPrimary)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function makePrimary(string $email): Email
    {
        return Email::fromArray($this->transport->request('POST', Path::expand('/api/v2/emails/{email}/make-primary', ['email' => $email]))->object());
    }

    /**
     * Email a confirmation link for an address.
     *
     * #### Who can call
     *
     * The record's owner, staff or a superuser; others who can see it get `permission_denied`.
     *
     * #### Behaviour
     *
     * Sends a confirmation email unless the address is already verified.
     *
     * #### Side effects
     *
     * Sends an email to the address.
     *
     * #### Idempotency
     *
     * Not idempotent: each call sends another email.
     *
     * `POST /api/v2/emails/{email}/send-confirmation` (sendEmailConfirmation)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function sendConfirmation(string $email): void
    {
        $this->transport->request('POST', Path::expand('/api/v2/emails/{email}/send-confirmation', ['email' => $email]));
    }
}
