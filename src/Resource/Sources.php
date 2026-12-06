<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\PayPossibleException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Source;
use PayPossible\Query\ListSourcesQuery;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The sources operations of the PayPossible API.
 */
final class Sources
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List funding sources.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: unremoved bank accounts of the caller and of the businesses they are a member or channel partner of. Superusers see every source.
     *
     * #### Behaviour
     *
     * Lists visible bank accounts.
     *
     * Ordering: `-date_created` (default), `date_created`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/sources` (listSources)
     *
     * @param ?ListSourcesQuery $query filters, ordering and page size
     * @return Paginator<Source> the first page, already fetched; iterate for every result
     * @throws PayPossibleException
     */
    public function list(?ListSourcesQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/sources', query: ($query ?? new ListSourcesQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Source::fromArray(...)), Source::fromArray(...));
    }

    /**
     * Get a funding source.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: unremoved bank accounts of the caller and of the businesses they are a member or channel partner of. Superusers see every source.
     *
     * #### Behaviour
     *
     * Returns a visible bank account.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/sources/{id}` (getSource)
     *
     * @throws PayPossibleException
     */
    public function get(string $id): Source
    {
        return Source::fromArray($this->transport->request('GET', Path::expand('/api/v2/sources/{id}', ['id' => $id]))->object());
    }
}
