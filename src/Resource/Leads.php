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
use PayPossible\Model\Lead;
use PayPossible\Model\LeadDetail;
use PayPossible\Model\LeadDetailWithTask;
use PayPossible\Query\ListLeadsQuery;
use PayPossible\Request\LeadCreate;
use PayPossible\Request\LeadReplace;
use PayPossible\Request\LeadUpdate;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The leads operations of the PayPossible API.
 */
final class Leads
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * Apply for financing.
     *
     * #### Who can call
     *
     * Anyone, including anonymous callers (application forms). Whose application it is depends on the caller: anonymous callers get a new consumer account for the applicant (an email already registered is a field error); business and ISO accounts apply for the account with the applicant's email, creating one if needed; anyone else applies for themselves.
     *
     * #### Behaviour
     *
     * Creates a pending lead with the applicant's details. The merchant is given by `merchant_id` or `merchant_code`; business and ISO accounts may only use their own businesses' merchants. A `cart_id` already used by a lead the caller can't see, or a `product_id` of another business, is a field error. With a cart, `amount` is the cart's total rounded up; with a product, its price × quantity, and `purpose` is the product's. Every section is created, empty if not sent. The response includes the SSN, the full account number, `token` and a tokenised `app_url` only for the callers their fields name, which include an anonymous caller creating a lead. To ask lenders for offers, call pingLead.
     *
     * #### Side effects
     *
     * Saves the applicant's details. May look up the phone's line type, which can take a moment. Adds the phone and address to the applicant's account as primary. Records the request's IP address and its location. Geocodes a new address in the background. Sends a status callback to `callback_url` in the background. May create the applicant's account and, with `verify_email`, send it an email confirmation once the lead is saved. All or nothing: on an error nothing is saved.
     *
     * #### Idempotency
     *
     * Not idempotent: each call creates a lead.
     *
     * `POST /api/v2/leads` (createLead)
     *
     * @param LeadCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AuthenticationException `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function create(LeadCreate|array $body): LeadDetail
    {
        return LeadDetail::fromArray($this->transport->request('POST', '/api/v2/leads', body: $body)->object());
    }

    /**
     * List leads.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see leads at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own applications. Staff with the lead view permission see all.
     *
     * #### Behaviour
     *
     * Lists visible leads with their status and applicant. The applicant's details, available actions and links are only in `getLead`; offers and loans are listed with `?lead=` on their own endpoints.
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
     * `GET /api/v2/leads` (listLeads)
     *
     * @param ?ListLeadsQuery $query filters, ordering and page size
     * @return Paginator<Lead> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListLeadsQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/leads', query: ($query ?? new ListLeadsQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Lead::fromArray(...)), Lead::fromArray(...));
    }

    /**
     * Get a lead with the applicant's details.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see leads at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, their own applications. Staff with the lead view permission see all.
     *
     * #### Behaviour
     *
     * Returns a visible lead with the applicant's details, what the caller may do with it (`actions`) and the application link. The SSN, the full bank account number, `token` and a tokenised `app_url` are only given to the callers their fields name; other callers get `ssn: null`, `has_ssn` and the number masked to its last 4 digits.
     *
     * #### Side effects
     *
     * None, except that each returned `token` is a newly issued login token (earlier ones stay valid until they expire).
     *
     * #### Idempotency
     *
     * Safe to repeat: nothing is changed.
     *
     * `GET /api/v2/leads/{id}` (getLead)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): LeadDetail
    {
        return LeadDetail::fromArray($this->transport->request('GET', Path::expand('/api/v2/leads/{id}', ['id' => $id]))->object());
    }

    /**
     * Replace a lead's details.
     *
     * #### Who can call
     *
     * Callers who can see the lead (see getLead), while it is pending; staff and superusers at any time. Otherwise `permission_denied`.
     *
     * #### Behaviour
     *
     * As updateLead, except that an omitted `agree` is reset to false and a `personal` section must include the applicant's names and email. The merchant is given by `merchant_id` or `merchant_code`; business and ISO accounts may only use their own businesses' merchants. A `cart_id` already used by a lead the caller can't see, or a `product_id` of another business, is a field error. With a cart, `amount` is the cart's total rounded up; with a product, its price × quantity, and `purpose` is the product's.
     *
     * #### Side effects
     *
     * Saves the applicant's details. May look up the phone's line type, which can take a moment. Adds the phone and address to the applicant's account as primary. Records the request's IP address and its location. Geocodes a new address in the background.
     *
     * #### Idempotency
     *
     * Idempotent.
     *
     * `PUT /api/v2/leads/{id}` (replaceLead)
     *
     * @param LeadReplace|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function replace(string $id, LeadReplace|array $body = []): LeadDetail
    {
        return LeadDetail::fromArray($this->transport->request('PUT', Path::expand('/api/v2/leads/{id}', ['id' => $id]), body: $body)->object());
    }

    /**
     * Update a lead.
     *
     * #### Who can call
     *
     * Callers who can see the lead (see getLead), while it is pending; staff and superusers at any time. Otherwise `permission_denied`.
     *
     * #### Behaviour
     *
     * Changes the fields sent and leaves the rest; within a section, only the fields sent change, and `null` clears one. A section the lead doesn't have yet is created. `amount` and `purpose` can change while the lead has no cart or product. The merchant is given by `merchant_id` or `merchant_code`; business and ISO accounts may only use their own businesses' merchants. A `cart_id` already used by a lead the caller can't see, or a `product_id` of another business, is a field error. With a cart, `amount` is the cart's total rounded up; with a product, its price × quantity, and `purpose` is the product's.
     *
     * #### Side effects
     *
     * Saves the applicant's details. May look up the phone's line type, which can take a moment. Adds the phone and address to the applicant's account as primary. Records the request's IP address and its location. Geocodes a new address in the background.
     *
     * #### Idempotency
     *
     * Idempotent.
     *
     * `PATCH /api/v2/leads/{id}` (updateLead)
     *
     * @param LeadUpdate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function update(string $id, LeadUpdate|array $body = []): LeadDetail
    {
        return LeadDetail::fromArray($this->transport->request('PATCH', Path::expand('/api/v2/leads/{id}', ['id' => $id]), body: $body)->object());
    }

    /**
     * Start a new application from a lead.
     *
     * #### Who can call
     *
     * The applicant, members of the merchant's business, superusers and staff with the copy permission; the lead must not be pending.
     *
     * #### Behaviour
     *
     * Creates a pending lead with the same merchant, amount and applicant's details, unchanged, and returns it (201). If the applicant already has a pending lead at the merchant, that lead is returned instead, also with 201. To start again with changes, once the lead has expired or is 30 days old, use reapplyLead.
     *
     * #### Side effects
     *
     * Creates the lead and copies of its sections.
     *
     * #### Idempotency
     *
     * Effectively idempotent: while the copy is pending, repeating the call returns it.
     *
     * `POST /api/v2/leads/{id}/copy` (copyLead)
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
    public function copy(string $id): LeadDetail
    {
        return LeadDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/leads/{id}/copy', ['id' => $id]))->object());
    }

    /**
     * Ask lenders for offers.
     *
     * #### Who can call
     *
     * The applicant, members of the merchant's business, superusers and staff with the ping permission, while the lead is pending.
     *
     * #### Behaviour
     *
     * Checks the lead is ready, as validateLead does, then queues the request to the merchant's lenders. The lead moves to `processing` and then to its outcome in the background: the response still shows it pending. Poll getLead, or use `callback_url`, for the result, or follow `task_id` with getTask; offers are listed with `listOffers?lead=`.
     *
     * #### Side effects
     *
     * Queues the lender requests in the background, which change the lead's status, create offers and send status callbacks.
     *
     * #### Idempotency
     *
     * Repeating while the lead is pending queues the request again; the task runs once per lead at a time and skips leads no longer pending.
     *
     * `POST /api/v2/leads/{id}/ping` (pingLead)
     *
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`
     * @throws TransitionNotAllowedException `transition_not_allowed`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function ping(string $id): LeadDetailWithTask
    {
        return LeadDetailWithTask::fromArray($this->transport->request('POST', Path::expand('/api/v2/leads/{id}/ping', ['id' => $id]))->object());
    }

    /**
     * Apply again with updated details.
     *
     * #### Who can call
     *
     * The applicant, members of the merchant's business, superusers and staff with the reapply permission, once the lead has expired or is 30 days old.
     *
     * #### Behaviour
     *
     * Creates a pending copy of the lead with the changes in the body applied as by updateLead, and returns it. Nothing is created if the changes are invalid.
     *
     * #### Side effects
     *
     * Creates the lead and copies of its sections; the same side effects as updateLead.
     *
     * #### Idempotency
     *
     * Not idempotent: each call creates a lead.
     *
     * `POST /api/v2/leads/{id}/reapply` (reapplyLead)
     *
     * @param LeadUpdate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function reapply(string $id, LeadUpdate|array $body = []): LeadDetail
    {
        return LeadDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/leads/{id}/reapply', ['id' => $id]), body: $body)->object());
    }

    /**
     * Check a lead is ready for lenders.
     *
     * #### Who can call
     *
     * Callers who can see the lead (see getLead), while it is pending.
     *
     * #### Behaviour
     *
     * Checks what pingLead needs: the merchant is active, `agree` is true, there is a cart, a product or an `amount` and `purpose`, the stored details are still valid (e.g. the next pay date hasn't passed), and the fields the merchant's lenders require are present. Problems are field errors (400); otherwise the lead is returned. Which fields lenders require is listed in searchMerchant's `ping_fields`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: changes nothing.
     *
     * `POST /api/v2/leads/{id}/validate` (validateLead)
     *
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `csrf_failed`, `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function validate(string $id): LeadDetail
    {
        return LeadDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/leads/{id}/validate', ['id' => $id]))->object());
    }
}
