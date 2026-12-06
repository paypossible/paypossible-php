<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\PayPossibleException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Cart;
use PayPossible\Request\CartCreate;
use PayPossible\Request\CartReplace;
use PayPossible\Request\CartUpdate;

/**
 * The carts operations of the PayPossible API.
 */
final class Carts
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * Create a cart.
     *
     * #### Who can call
     *
     * Anyone, including anonymous callers (store checkouts).
     *
     * #### Behaviour
     *
     * Creates a cart with its items; pass its `id` as `cart_id` to createLead. Amounts default to 0.00. Anonymous callers can't read the cart back.
     *
     * #### Side effects
     *
     * Creates the cart and its items.
     *
     * #### Idempotency
     *
     * Not idempotent: each call creates a cart.
     *
     * `POST /api/v2/carts` (createCart)
     *
     * @param CartCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws PayPossibleException
     */
    public function create(CartCreate|array $body): Cart
    {
        return Cart::fromArray($this->transport->request('POST', '/api/v2/carts', body: $body)->object());
    }

    /**
     * Get a cart.
     *
     * #### Who can call
     *
     * Any authenticated user with the cart's `id`, until a lead uses the cart. From then on, only callers who can see one of the leads using it, and staff; to anyone else it is not found.
     *
     * #### Behaviour
     *
     * Returns the cart with its items and totals.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/carts/{id}` (getCart)
     *
     * @throws PayPossibleException
     */
    public function get(string $id): Cart
    {
        return Cart::fromArray($this->transport->request('GET', Path::expand('/api/v2/carts/{id}', ['id' => $id]))->object());
    }

    /**
     * Replace a cart's contents.
     *
     * #### Who can call
     *
     * Any authenticated user with the cart's `id`, until a lead uses the cart. From then on, only callers who can see one of the leads using it, and staff; to anyone else it is not found.
     *
     * #### Behaviour
     *
     * Replaces the cart's fields and items: omitted amounts become 0.00 and omitted references are cleared. Totals are recomputed from the items. `items` is the complete list: items with an `id` are updated, items without are added and items left out are removed; an `id` that isn't one of the cart's items is a field error.
     *
     * #### Side effects
     *
     * Updates, adds and removes items.
     *
     * #### Idempotency
     *
     * Idempotent, except that items sent without an `id` are added each time.
     *
     * `PUT /api/v2/carts/{id}` (replaceCart)
     *
     * @param CartReplace|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws PayPossibleException
     */
    public function replace(string $id, CartReplace|array $body): Cart
    {
        return Cart::fromArray($this->transport->request('PUT', Path::expand('/api/v2/carts/{id}', ['id' => $id]), body: $body)->object());
    }

    /**
     * Update a cart.
     *
     * #### Who can call
     *
     * Any authenticated user with the cart's `id`, until a lead uses the cart. From then on, only callers who can see one of the leads using it, and staff; to anyone else it is not found.
     *
     * #### Behaviour
     *
     * Changes the fields sent and leaves the rest; without `items` the items are kept. Totals are recomputed from the items. `items` is the complete list: items with an `id` are updated, items without are added and items left out are removed; an `id` that isn't one of the cart's items is a field error.
     *
     * #### Side effects
     *
     * Updates, adds and removes items when `items` is sent.
     *
     * #### Idempotency
     *
     * Idempotent, except that items sent without an `id` are added each time.
     *
     * `PATCH /api/v2/carts/{id}` (updateCart)
     *
     * @param CartUpdate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws PayPossibleException
     */
    public function update(string $id, CartUpdate|array $body = []): Cart
    {
        return Cart::fromArray($this->transport->request('PATCH', Path::expand('/api/v2/carts/{id}', ['id' => $id]), body: $body)->object());
    }
}
