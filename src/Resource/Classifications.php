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
use PayPossible\Model\Classification;
use PayPossible\Query\ListClassificationsQuery;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The classifications operations of the PayPossible API.
 */
final class Classifications
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List industry classifications.
     *
     * #### Who can call
     *
     * Any authenticated user. The list is the same for everyone.
     *
     * #### Behaviour
     *
     * Lists the industry subcategories businesses are classified under, with their category.
     *
     * Ordering: `name` (default).
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/classifications` (listClassifications)
     *
     * @param ?ListClassificationsQuery $query filters, ordering and page size
     * @return Paginator<Classification> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListClassificationsQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/classifications', query: ($query ?? new ListClassificationsQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Classification::fromArray(...)), Classification::fromArray(...));
    }

    /**
     * Get an industry classification.
     *
     * #### Who can call
     *
     * Any authenticated user.
     *
     * #### Behaviour
     *
     * Returns an industry subcategory.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/classifications/{id}` (getClassification)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Classification
    {
        return Classification::fromArray($this->transport->request('GET', Path::expand('/api/v2/classifications/{id}', ['id' => $id]))->object());
    }
}
