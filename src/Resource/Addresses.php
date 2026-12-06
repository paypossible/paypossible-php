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
use PayPossible\Model\Address;
use PayPossible\Query\ListAddressesQuery;
use PayPossible\Request\AddressCreate;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The addresses operations of the PayPossible API.
 */
final class Addresses
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List addresses.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: the caller's own records, and those of the ISO partners of the businesses the caller is a member of (as in v1). Applicants' details are on their leads, not here.
     *
     * #### Behaviour
     *
     * Lists visible addresses.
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
     * `GET /api/v2/addresses` (listAddresses)
     *
     * @param ?ListAddressesQuery $query filters, ordering and page size
     * @return Paginator<Address> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListAddressesQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/addresses', query: ($query ?? new ListAddressesQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Address::fromArray(...)), Address::fromArray(...));
    }

    /**
     * Add an address for the caller.
     *
     * #### Who can call
     *
     * Any authenticated user, for themselves.
     *
     * #### Behaviour
     *
     * Cleans and normalises the address (punctuation, capitalisation, USPS-style abbreviations) before saving it; the response shows the stored form. `type` is set to unknown.
     *
     * #### Side effects
     *
     * Creates the address; with `primary`, unsets the caller's other primary address. Geocodes the address in the background.
     *
     * #### Idempotency
     *
     * Not idempotent: each call adds an address.
     *
     * `POST /api/v2/addresses` (createAddress)
     *
     * @param AddressCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function create(AddressCreate|array $body): Address
    {
        return Address::fromArray($this->transport->request('POST', '/api/v2/addresses', body: $body)->object());
    }

    /**
     * Get an address.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: the caller's own records, and those of the ISO partners of the businesses the caller is a member of (as in v1). Applicants' details are on their leads, not here.
     *
     * #### Behaviour
     *
     * Returns a visible address.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/addresses/{id}` (getAddress)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Address
    {
        return Address::fromArray($this->transport->request('GET', Path::expand('/api/v2/addresses/{id}', ['id' => $id]))->object());
    }

    /**
     * Make an address the user's primary address.
     *
     * #### Who can call
     *
     * The record's owner, staff or a superuser; others who can see it get `permission_denied`.
     *
     * #### Behaviour
     *
     * Marks the address primary and unsets the owner's other primary address.
     *
     * #### Side effects
     *
     * Updates the owner's addresses.
     *
     * #### Idempotency
     *
     * Idempotent.
     *
     * `POST /api/v2/addresses/{id}/make-primary` (makeAddressPrimary)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function makePrimary(string $id): Address
    {
        return Address::fromArray($this->transport->request('POST', Path::expand('/api/v2/addresses/{id}/make-primary', ['id' => $id]))->object());
    }
}
