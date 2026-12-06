<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\AccountLockedException;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\NotFoundException;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\PermissionDeniedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Business;
use PayPossible\Model\BusinessUser;
use PayPossible\Query\ListBusinessesQuery;
use PayPossible\Query\ListBusinessUsersQuery;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The businesses operations of the PayPossible API.
 */
final class Businesses
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List businesses.
     *
     * #### Who can call
     *
     * Business and ISO accounts. Visible: active businesses the caller is a member or channel partner of; staff with the business view permission see all.
     *
     * #### Behaviour
     *
     * Lists visible businesses with their contact details. Members are listed by `listBusinessUsers`.
     *
     * Ordering: `-date_created` (default), `date_created`, `name`, `-name`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/businesses` (listBusinesses)
     *
     * @param ?ListBusinessesQuery $query filters, ordering and page size
     * @return Paginator<Business> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `permission_denied`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListBusinessesQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/businesses', query: ($query ?? new ListBusinessesQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Business::fromArray(...)), Business::fromArray(...));
    }

    /**
     * Get a business.
     *
     * #### Who can call
     *
     * Business and ISO accounts. Visible: active businesses the caller is a member or channel partner of; staff with the business view permission see all.
     *
     * #### Behaviour
     *
     * Returns a visible business with its contact details.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/businesses/{id}` (getBusiness)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Business
    {
        return Business::fromArray($this->transport->request('GET', Path::expand('/api/v2/businesses/{id}', ['id' => $id]))->object());
    }

    /**
     * List a business's members.
     *
     * #### Who can call
     *
     * Business and ISO accounts. Visible: active businesses the caller is a member or channel partner of; staff with the business view permission see all.
     *
     * #### Behaviour
     *
     * Lists the members of a visible business, with whether each administers or owns it.
     *
     * Ordering: `username` (default), `-username`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/businesses/{id}/users` (listBusinessUsers)
     *
     * @param ?ListBusinessUsersQuery $query filters, ordering and page size
     * @return Paginator<BusinessUser> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function listUsers(string $id, ?ListBusinessUsersQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', Path::expand('/api/v2/businesses/{id}/users', ['id' => $id]), query: ($query ?? new ListBusinessUsersQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), BusinessUser::fromArray(...)), BusinessUser::fromArray(...));
    }
}
