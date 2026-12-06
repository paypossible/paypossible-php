<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\NotFoundException;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Product;
use PayPossible\Query\ListProductsQuery;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The products operations of the PayPossible API.
 */
final class Products
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List products.
     *
     * #### Who can call
     *
     * Anyone: catalogs are public, and credentials are ignored.
     *
     * #### Behaviour
     *
     * Lists active products. Filter by `business` or `merchant` to get one catalog.
     *
     * Ordering: `sort_order` (default), `-sort_order`, `price`, `-price`, `description`, `-date_created`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only. Responses may be cached for five minutes.
     *
     * `GET /api/v2/products` (listProducts)
     *
     * @param ?ListProductsQuery $query filters, ordering and page size
     * @return Paginator<Product> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListProductsQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/products', query: ($query ?? new ListProductsQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Product::fromArray(...)), Product::fromArray(...));
    }

    /**
     * Get a product.
     *
     * #### Who can call
     *
     * Anyone: catalogs are public, and credentials are ignored.
     *
     * #### Behaviour
     *
     * Returns an active product; inactive products are not found.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only. Responses may be cached for five minutes.
     *
     * `GET /api/v2/products/{id}` (getProduct)
     *
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Product
    {
        return Product::fromArray($this->transport->request('GET', Path::expand('/api/v2/products/{id}', ['id' => $id]))->object());
    }
}
