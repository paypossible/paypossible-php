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
use PayPossible\Exception\RateLimitedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Exception\TransitionNotAllowedException;
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Loan;
use PayPossible\Model\LoanDetail;
use PayPossible\Model\LoanDetailWithTask;
use PayPossible\Model\OrderDetail;
use PayPossible\Query\ListLoansQuery;
use PayPossible\Request\SDKCallbackInput;
use PayPossible\Support\Created;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The loans operations of the PayPossible API.
 */
final class Loans
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List loans.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see loans at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own loans. Staff with the loan view permission see all.
     *
     * #### Behaviour
     *
     * Lists visible loans with amounts, terms and lender. Orders against a loan are listed with `listOrders?loan=`.
     *
     * Ordering: `-date_created` (default), `date_created`, `-date_updated`, `date_updated`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/loans` (listLoans)
     *
     * @param ?ListLoansQuery $query filters, ordering and page size
     * @return Paginator<Loan> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListLoansQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/loans', query: ($query ?? new ListLoansQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Loan::fromArray(...)), Loan::fromArray(...));
    }

    /**
     * Get a loan.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see loans at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own loans. Staff with the loan view permission see all.
     *
     * #### Behaviour
     *
     * Returns a visible loan with its contract links and what the caller may do with it. `create_order` is false for declined, unfunded or locked loans.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/loans/{id}` (getLoan)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): LoanDetail
    {
        return LoanDetail::fromArray($this->transport->request('GET', Path::expand('/api/v2/loans/{id}', ['id' => $id]))->object());
    }

    /**
     * Start the order for a loan.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see loans at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own loans. Staff with the loan view permission see all.
     *
     * #### Behaviour
     *
     * Returns the loan's pending or sent order (200) if it has one. Otherwise creates one (201) for the loan's customer and merchant, dated today, with the lead's cart items, tax, shipping and discount (no tax for lease-to-own loans) or its product; and, when the business sends orders automatically and the order can be sent, sends it. Declined and unfunded loans get `loan_declined`, and locked loans `loan_locked`.
     *
     * #### Side effects
     *
     * Creates the order and its items; queues its status callback, and when sent, the lender notification, alert and offer revision.
     *
     * #### Idempotency
     *
     * Idempotent while the order is pending or sent: repeating returns it unchanged.
     *
     * `POST /api/v2/loans/{id}/create-order` (createLoanOrder)
     *
     * @return Created<OrderDetail> the object, and whether it was created (201) rather than already existing (200)
     * @throws BadRequestException `loan_declined`, `loan_locked`
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function createOrder(string $id): Created
    {
        $response = $this->transport->request('POST', Path::expand('/api/v2/loans/{id}/create-order', ['id' => $id]));

        return new Created(OrderDetail::fromArray($response->object()), $response->statusCode() === 201);
    }

    /**
     * Report a lender SDK's result for a loan.
     *
     * #### Who can call
     *
     * Callers who can see the loan and are its customer, a member of the merchant's business or a superuser; staff need the SDK permission.
     *
     * #### Behaviour
     *
     * For loans with lenders whose approval flow runs in the customer's browser, while the customer hasn't finished it (`customer`, with the flow still open): passes the SDK's result to the lender's integration, which records it and syncs the loan. The loan's status is whatever the sync set.
     *
     * #### Side effects
     *
     * Calls the lender synchronously and updates the loan.
     *
     * #### Idempotency
     *
     * Not idempotent.
     *
     * `POST /api/v2/loans/{id}/sdk-callback` (sdkCallbackLoan)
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
    public function sdkCallback(string $id, SDKCallbackInput|array $body): LoanDetail
    {
        return LoanDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/loans/{id}/sdk-callback', ['id' => $id]), body: $body)->object());
    }

    /**
     * Get parameters for a lender's SDK for a loan.
     *
     * #### Who can call
     *
     * Callers who can see the loan and are its customer, a member of the merchant's business or a superuser; staff need the SDK permission.
     *
     * #### Behaviour
     *
     * For loans with lenders whose approval flow runs in the customer's browser, while the customer hasn't finished it: the parameters to start the lender's SDK with (a session token), or null.
     *
     * #### Side effects
     *
     * Calls the lender synchronously for a session token.
     *
     * #### Idempotency
     *
     * Safe to repeat; each call may get a new session token.
     *
     * `GET /api/v2/loans/{id}/sdk-params` (getLoanSdkParams)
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
        $response = $this->transport->request('GET', Path::expand('/api/v2/loans/{id}/sdk-params', ['id' => $id]));

        return $response->data === null ? null : $response->object();
    }

    /**
     * Sync a loan with its lender.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see loans at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own loans. Staff with the loan view permission see all.
     *
     * #### Behaviour
     *
     * Queues fetching the loan's latest state from the lender; the response shows it before the sync, and `task_id` follows the sync with getTask. Limited to 5 calls a minute per caller.
     *
     * #### Side effects
     *
     * Queues the sync in the background, which updates the loan.
     *
     * #### Idempotency
     *
     * Safe to repeat, within the rate limit.
     *
     * `POST /api/v2/loans/{id}/refresh` (refreshLoan)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws NotFoundException `not_found`
     * @throws RateLimitedException `throttled`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function refresh(string $id): LoanDetailWithTask
    {
        return LoanDetailWithTask::fromArray($this->transport->request('POST', Path::expand('/api/v2/loans/{id}/refresh', ['id' => $id]))->object());
    }
}
