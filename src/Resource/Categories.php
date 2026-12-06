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
use PayPossible\Model\Category;
use PayPossible\Query\ListCategoriesQuery;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The categories operations of the PayPossible API.
 */
final class Categories
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List product categories.
     *
     * #### Who can call
     *
     * Anyone: catalogs are public, and credentials are ignored.
     *
     * #### Behaviour
     *
     * Lists categories that contain at least one active product, with how many.
     *
     * Ordering: `sort_order` (default), `-sort_order`, `name`, `-product_count`, `product_count`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only. Responses may be cached for five minutes.
     *
     * `GET /api/v2/categories` (listCategories)
     *
     * @param ?ListCategoriesQuery $query filters, ordering and page size
     * @return Paginator<Category> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListCategoriesQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/categories', query: ($query ?? new ListCategoriesQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Category::fromArray(...)), Category::fromArray(...));
    }

    /**
     * Get a product category.
     *
     * #### Who can call
     *
     * Anyone: catalogs are public, and credentials are ignored.
     *
     * #### Behaviour
     *
     * Returns a category; one without active products is not found.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only. Responses may be cached for five minutes.
     *
     * `GET /api/v2/categories/{id}` (getCategory)
     *
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Category
    {
        return Category::fromArray($this->transport->request('GET', Path::expand('/api/v2/categories/{id}', ['id' => $id]))->object());
    }
}
