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
use PayPossible\Exception\TransitionNotAllowedException;
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Order;
use PayPossible\Model\OrderDetail;
use PayPossible\Model\OrderDetailWithTask;
use PayPossible\Query\ListOrdersQuery;
use PayPossible\Request\ApproveInput;
use PayPossible\Request\OrderCreate;
use PayPossible\Request\OrderReplace;
use PayPossible\Request\OrderUpdate;
use PayPossible\Request\SDKCallbackInput;
use PayPossible\Request\ShipInput;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The orders operations of the PayPossible API.
 */
final class Orders
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List orders.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see orders at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own orders. Staff with the order view permission see all.
     *
     * #### Behaviour
     *
     * Lists visible orders with their amounts and dates. Items, the customer link and actions are only in `getOrder`; offers for an order are listed with `listOffers?order=`.
     *
     * Ordering: `-date_created` (default), `date_created`, `-date_updated`, `date_updated`, `-total`, `total`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/orders` (listOrders)
     *
     * @param ?ListOrdersQuery $query filters, ordering and page size
     * @return Paginator<Order> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListOrdersQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/orders', query: ($query ?? new ListOrdersQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Order::fromArray(...)), Order::fromArray(...));
    }

    /**
     * Create an order.
     *
     * #### Who can call
     *
     * Any authenticated user. Business and ISO accounts, for their own businesses' merchants.
     *
     * #### Behaviour
     *
     * Creates a pending order with its items. The merchant is given by `merchant_id` or `merchant_code`; business and ISO accounts may only use their own businesses' merchants. The customer is the applicant of `lead_id` (a lead the caller can see), or is found by `customer.email` or given a new account; an email of another account than the caller's is a field error. Amounts default to 0.00. An order created here has no loan, so it can be changed, cancelled or deleted but not sent, approved or paid. To finance a purchase, start its order from the approved loan with createLoanOrder instead.
     *
     * #### Side effects
     *
     * Creates the order and its items, and may create the customer's account (no email is sent). Queues the order's status callback.
     *
     * #### Idempotency
     *
     * Not idempotent: each call creates an order.
     *
     * `POST /api/v2/orders` (createOrder)
     *
     * @param OrderCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function create(OrderCreate|array $body): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('POST', '/api/v2/orders', body: $body)->object());
    }

    /**
     * Get an order with its items.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see orders at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own orders. Staff with the order view permission see all.
     *
     * #### Behaviour
     *
     * Returns a visible order with its items, installed parts, the customer's order link and what the caller may do with it. `order_url` includes the customer's login token for the customer, staff and admins of the merchant's business.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/orders/{id}` (getOrder)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('GET', Path::expand('/api/v2/orders/{id}', ['id' => $id]))->object());
    }

    /**
     * Replace an order's details.
     *
     * #### Who can call
     *
     * Callers who can see the order (see getOrder), while it is pending or sent, including its customer; staff and superusers at any time. Otherwise `permission_denied`.
     *
     * #### Behaviour
     *
     * Replaces the order's details and items: omitted amounts become 0.00 and omitted references are cleared. `items` is the complete list: items with an `id` are updated, items without are added and items left out are removed; an `id` that isn't one of the order's items is a field error. Totals are recomputed. The merchant is given by `merchant_id` or `merchant_code`; business and ISO accounts may only use their own businesses' merchants. The customer is the applicant of `lead_id` (a lead the caller can see), or is found by `customer.email` or given a new account; an email of another account than the caller's is a field error.
     *
     * #### Side effects
     *
     * Updates, adds and removes items.
     *
     * #### Idempotency
     *
     * Idempotent, except that items sent without an `id` are added each time.
     *
     * `PUT /api/v2/orders/{id}` (replaceOrder)
     *
     * @param OrderReplace|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function replace(string $id, OrderReplace|array $body): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('PUT', Path::expand('/api/v2/orders/{id}', ['id' => $id]), body: $body)->object());
    }

    /**
     * Update an order.
     *
     * #### Who can call
     *
     * Callers who can see the order (see getOrder), while it is pending or sent, including its customer; staff and superusers at any time. Otherwise `permission_denied`.
     *
     * #### Behaviour
     *
     * Changes the fields sent and leaves the rest; without `items` the items are kept. `items` is the complete list: items with an `id` are updated, items without are added and items left out are removed; an `id` that isn't one of the order's items is a field error. Totals are recomputed. The merchant is given by `merchant_id` or `merchant_code`; business and ISO accounts may only use their own businesses' merchants. The customer is the applicant of `lead_id` (a lead the caller can see), or is found by `customer.email` or given a new account; an email of another account than the caller's is a field error. A sent order isn't sent to the lender again.
     *
     * #### Side effects
     *
     * Updates, adds and removes items when `items` is sent.
     *
     * #### Idempotency
     *
     * Idempotent, except that items sent without an `id` are added each time.
     *
     * `PATCH /api/v2/orders/{id}` (updateOrder)
     *
     * @param OrderUpdate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function update(string $id, OrderUpdate|array $body = []): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('PATCH', Path::expand('/api/v2/orders/{id}', ['id' => $id]), body: $body)->object());
    }

    /**
     * Delete a pending order.
     *
     * #### Who can call
     *
     * Callers who can see the order (see getOrder), including its customer, while it is pending. Otherwise `permission_denied`.
     *
     * #### Behaviour
     *
     * Deletes the order and its items. Its offers and transfers are kept.
     *
     * #### Side effects
     *
     * Deletes the order and its items.
     *
     * #### Idempotency
     *
     * Idempotent in effect: deleting again is a 404.
     *
     * `DELETE /api/v2/orders/{id}` (deleteOrder)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function delete(string $id): void
    {
        $this->transport->request('DELETE', Path::expand('/api/v2/orders/{id}', ['id' => $id]));
    }

    /**
     * Approve an order for financing.
     *
     * #### Who can call
     *
     * The order's customer, superusers and staff with the approve permission; admins of the merchant's business only when the merchant doesn't contact customers.
     *
     * #### Behaviour
     *
     * From `sent` or `approving`, to `approving`. The order needs a loan with status `approved`, `funded`, `review`, or `customer` (with a contract), that isn't locked or direct-to-consumer, covers the total, and is escrowed or applied for on this site. Some lenders need another order of the loan to be approved first. `offer_id` picks one of the order's offers; lenders that verify a one-time passcode need one that is `otp_valid`. For loans applied for on this site, the order is submitted to the lender in the background, which moves it on; `task_id` follows the submission with getTask (null when nothing was submitted).
     *
     * #### Side effects
     *
     * Queues the submission to the lender in the background, which syncs the loan and sends a status callback. Queued work runs once the new status is saved.
     *
     * #### Idempotency
     *
     * Not idempotent: once the order is past the action's starting states, repeating is refused with `transition_not_allowed`.
     *
     * `POST /api/v2/orders/{id}/approve` (approveOrder)
     *
     * @param ApproveInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function approve(string $id, ApproveInput|array $body = []): OrderDetailWithTask
    {
        return OrderDetailWithTask::fromArray($this->transport->request('POST', Path::expand('/api/v2/orders/{id}/approve', ['id' => $id]), body: $body)->object());
    }

    /**
     * Cancel an order.
     *
     * #### Who can call
     *
     * Admins of the merchant's business, superusers and staff with the cancel permission.
     *
     * #### Behaviour
     *
     * From `pending`, `sent`, `approving`, `approved` or `shipped`, to `cancelling`. Loans applied for on this site have the order cancelled with the lender in the background; for escrowed loans the order's first payment transfer is cancelled at once. `task_id` follows a lender cancellation with getTask (null when nothing was queued).
     *
     * #### Side effects
     *
     * Queues the cancellation with the lender in the background, or cancels the escrow payment transfer synchronously. Queued work runs once the new status is saved.
     *
     * #### Idempotency
     *
     * Not idempotent: once the order is past the action's starting states, repeating is refused with `transition_not_allowed`.
     *
     * `POST /api/v2/orders/{id}/cancel` (cancelOrder)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function cancel(string $id): OrderDetailWithTask
    {
        return OrderDetailWithTask::fromArray($this->transport->request('POST', Path::expand('/api/v2/orders/{id}/cancel', ['id' => $id]))->object());
    }

    /**
     * Pay for an order from the customer's bank.
     *
     * #### Who can call
     *
     * The order's customer, superusers and staff with the pay permission.
     *
     * #### Behaviour
     *
     * From `pending` or `sent`, to `processing`. For funded loans that aren't escrowed (or are direct-to-consumer), when the business is verified for payments and the customer has a verified bank account (and is verified, for totals over $5,000). Pays the total from the customer's bank to the business, adding the business's fee pass-through if it has one.
     *
     * #### Side effects
     *
     * Creates a payment transfer synchronously; may update the order's fee.
     *
     * #### Idempotency
     *
     * Not idempotent: once the order is past the action's starting states, repeating is refused with `transition_not_allowed`.
     *
     * `POST /api/v2/orders/{id}/pay` (payOrder)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function pay(string $id): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/orders/{id}/pay', ['id' => $id]))->object());
    }

    /**
     * Refund an order.
     *
     * #### Who can call
     *
     * Admins of the merchant's business, superusers and staff with the refund permission.
     *
     * #### Behaviour
     *
     * From `processing` or `paid`, to `refunding`, when the business allows refunds and the order is within its refund period (or the loan is a test). Records a refund of the total; it is processed separately.
     *
     * #### Side effects
     *
     * Records the refund.
     *
     * #### Idempotency
     *
     * Not idempotent: once the order is past the action's starting states, repeating is refused with `transition_not_allowed`.
     *
     * `POST /api/v2/orders/{id}/refund` (refundOrder)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function refund(string $id): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/orders/{id}/refund', ['id' => $id]))->object());
    }

    /**
     * Send an order to the customer to approve.
     *
     * #### Who can call
     *
     * Members of the merchant's business, superusers and staff with the send permission.
     *
     * #### Behaviour
     *
     * From `pending` or `sent`, to `sent`. The order needs items, a total above zero, a loan with a lender covering the total, and at least the lender's minimum purchase, for lenders that have one. Clears the order's errors.
     *
     * #### Side effects
     *
     * Queues the status callback, the order-sent alert to the customer and the revision of the lender's offers. Queued work runs once the new status is saved.
     *
     * #### Idempotency
     *
     * Not idempotent: once the order is past the action's starting states, repeating is refused with `transition_not_allowed`.
     *
     * `POST /api/v2/orders/{id}/send` (sendOrder)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function send(string $id): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/orders/{id}/send', ['id' => $id]))->object());
    }

    /**
     * Mark an order shipped or installed.
     *
     * #### Who can call
     *
     * Members of the merchant's business, superusers and staff with the ship permission.
     *
     * #### Behaviour
     *
     * From `approved`, to `shipped`, for lenders that need to know. Records the install date and, with `parts`, each installed unit, replacing any sent before; lenders that fund on install details require `parts`.
     *
     * #### Side effects
     *
     * Saves the install details; Shopify orders are marked paid.
     *
     * #### Idempotency
     *
     * Not idempotent: once the order is past the action's starting states, repeating is refused with `transition_not_allowed`.
     *
     * `POST /api/v2/orders/{id}/ship` (shipOrder)
     *
     * @param ShipInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function ship(string $id, ShipInput|array $body = []): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/orders/{id}/ship', ['id' => $id]), body: $body)->object());
    }

    /**
     * Report a lender SDK's result for an order.
     *
     * #### Who can call
     *
     * Callers who can see the order and are its customer, a member of the merchant's business or a superuser; staff need the SDK permission.
     *
     * #### Behaviour
     *
     * For orders with lenders whose SDK confirms the order in the customer's browser, while `sent` or `approving` and no other order of the loan is approved: passes the SDK's confirmation to the lender's integration. Without a `token` the order goes back to `sent` with an error; with one it is submitted to the lender. The order's status is whatever the integration set.
     *
     * #### Side effects
     *
     * Calls the lender synchronously and updates the order.
     *
     * #### Idempotency
     *
     * Not idempotent: once the order is past the action's starting states, repeating is refused with `transition_not_allowed`.
     *
     * `POST /api/v2/orders/{id}/sdk-callback` (sdkCallbackOrder)
     *
     * @param SDKCallbackInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function sdkCallback(string $id, SDKCallbackInput|array $body): OrderDetail
    {
        return OrderDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/orders/{id}/sdk-callback', ['id' => $id]), body: $body)->object());
    }

    /**
     * Get parameters for a lender's SDK for an order.
     *
     * #### Who can call
     *
     * Callers who can see the order and are its customer, a member of the merchant's business or a superuser; staff need the SDK permission.
     *
     * #### Behaviour
     *
     * For orders with lenders whose SDK confirms the order in the customer's browser, while `sent` or `approving`: the parameters to start the lender's SDK with (a session token), or null.
     *
     * #### Side effects
     *
     * Calls the lender synchronously; may save the order's tax from the lender's tax rates.
     *
     * #### Idempotency
     *
     * Safe to repeat; each call may get a new session token.
     *
     * `GET /api/v2/orders/{id}/sdk-params` (getOrderSdkParams)
     *
     * @return array<mixed>|null
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function sdkParams(string $id): ?array
    {
        $response = $this->transport->request('GET', Path::expand('/api/v2/orders/{id}/sdk-params', ['id' => $id]));

        return $response->data === null ? null : $response->object();
    }
}
