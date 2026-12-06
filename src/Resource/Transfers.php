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
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Transfer;
use PayPossible\Query\ListTransfersQuery;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The transfers operations of the PayPossible API.
 */
final class Transfers
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List transfers.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: transfers to or from the caller, the businesses they are a member or channel partner of, or those parties' funding sources. Staff with the transfer view permission see all.
     *
     * #### Behaviour
     *
     * Lists visible transfers.
     *
     * Ordering: `-date_created` (default), `date_created`, `-amount`, `amount`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/transfers` (listTransfers)
     *
     * @param ?ListTransfersQuery $query filters, ordering and page size
     * @return Paginator<Transfer> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListTransfersQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/transfers', query: ($query ?? new ListTransfersQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Transfer::fromArray(...)), Transfer::fromArray(...));
    }

    /**
     * Get a transfer.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: transfers to or from the caller, the businesses they are a member or channel partner of, or those parties' funding sources. Staff with the transfer view permission see all.
     *
     * #### Behaviour
     *
     * Returns a visible transfer.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/transfers/{id}` (getTransfer)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Transfer
    {
        return Transfer::fromArray($this->transport->request('GET', Path::expand('/api/v2/transfers/{id}', ['id' => $id]))->object());
    }
}
