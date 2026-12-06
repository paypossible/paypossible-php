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
use PayPossible\Model\Phone;
use PayPossible\Model\PhoneNumberOutput;
use PayPossible\Query\ListPhonesQuery;
use PayPossible\Request\PhoneCreate;
use PayPossible\Request\PhoneNumberInput;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The phones operations of the PayPossible API.
 */
final class Phones
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List phone numbers.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: the caller's own records, and those of the ISO partners of the businesses the caller is a member of (as in v1). Applicants' details are on their leads, not here.
     *
     * #### Behaviour
     *
     * Lists visible phone numbers.
     *
     * Ordering: `-date_updated` (default), `date_updated`, `-date_added`, `date_added`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/phones` (listPhones)
     *
     * @param ?ListPhonesQuery $query filters, ordering and page size
     * @return Paginator<Phone> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListPhonesQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/phones', query: ($query ?? new ListPhonesQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Phone::fromArray(...)), Phone::fromArray(...));
    }

    /**
     * Add a phone number for the caller.
     *
     * #### Who can call
     *
     * Any authenticated user, for themselves.
     *
     * #### Behaviour
     *
     * Parses the number (US national format is accepted) and looks up its line type. A number the lookup service rejects is a field error on `number`.
     *
     * #### Side effects
     *
     * May look up the number's line type, which can take a moment. Creates the number; with `primary`, unsets the caller's other primary number.
     *
     * #### Idempotency
     *
     * Not idempotent: each call adds a number.
     *
     * `POST /api/v2/phones` (createPhone)
     *
     * @param PhoneCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function create(PhoneCreate|array $body): Phone
    {
        return Phone::fromArray($this->transport->request('POST', '/api/v2/phones', body: $body)->object());
    }

    /**
     * Check that a phone number is valid.
     *
     * #### Who can call
     *
     * Anyone, including anonymous callers.
     *
     * #### Behaviour
     *
     * Parses the number and returns it in E.164 format. Doesn't check whether it is in use or look up its line type.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe to repeat.
     *
     * `POST /api/v2/phones/validate` (validatePhone)
     *
     * @param PhoneNumberInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function validate(PhoneNumberInput|array $body): PhoneNumberOutput
    {
        return PhoneNumberOutput::fromArray($this->transport->request('POST', '/api/v2/phones/validate', body: $body)->object());
    }

    /**
     * Get a phone number.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: the caller's own records, and those of the ISO partners of the businesses the caller is a member of (as in v1). Applicants' details are on their leads, not here.
     *
     * #### Behaviour
     *
     * Returns a visible phone number.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/phones/{id}` (getPhone)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Phone
    {
        return Phone::fromArray($this->transport->request('GET', Path::expand('/api/v2/phones/{id}', ['id' => $id]))->object());
    }

    /**
     * Make a phone number the user's primary number.
     *
     * #### Who can call
     *
     * The record's owner, staff or a superuser; others who can see it get `permission_denied`.
     *
     * #### Behaviour
     *
     * Marks the number primary and unsets the owner's other primary number.
     *
     * #### Side effects
     *
     * Updates the owner's phone numbers.
     *
     * #### Idempotency
     *
     * Idempotent.
     *
     * `POST /api/v2/phones/{id}/make-primary` (makePhonePrimary)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function makePrimary(string $id): Phone
    {
        return Phone::fromArray($this->transport->request('POST', Path::expand('/api/v2/phones/{id}/make-primary', ['id' => $id]))->object());
    }
}
