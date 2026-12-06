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
use PayPossible\Model\Offer;
use PayPossible\Model\OfferDetail;
use PayPossible\Model\OfferDetailWithTask;
use PayPossible\Query\ListOffersQuery;
use PayPossible\Request\OfferApply;
use PayPossible\Request\SDKAuthInput;
use PayPossible\Request\SDKCallbackInput;
use PayPossible\Request\SendOTPInput;
use PayPossible\Request\ValidateOTPInput;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The offers operations of the PayPossible API.
 */
final class Offers
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List offers.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see offers on leads at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, offers on their own leads and orders. Offers made only for an order (with no lead) are visible to the customer and staff, not to business or ISO accounts, as in v1. Staff with the offer view permission see all.
     *
     * #### Behaviour
     *
     * Lists visible offers with their amounts, rates and terms, both as values and as v1's formatted strings (`display`). Documents, the apply link, required fields and actions are only in `getOffer`. Use `?lead=` or `?order=` for one application's offers.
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
     * `GET /api/v2/offers` (listOffers)
     *
     * @param ?ListOffersQuery $query filters, ordering and page size
     * @return Paginator<Offer> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListOffersQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/offers', query: ($query ?? new ListOffersQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Offer::fromArray(...)), Offer::fromArray(...));
    }

    /**
     * Get an offer with how to apply.
     *
     * #### Who can call
     *
     * Any authenticated user. Visible: business accounts see offers on leads at merchants of businesses they are a member of; ISO accounts, of businesses they are channel partner of; other users, offers on their own leads and orders. Offers made only for an order (with no lead) are visible to the customer and staff, not to business or ISO accounts, as in v1. Staff with the offer view permission see all.
     *
     * #### Behaviour
     *
     * Returns a visible offer with its documents, the fields needed to apply, where to apply, and what the caller may do with it. While the offer is `offered`, `apply_url` includes the applicant's login token for the applicant, staff and admins of the merchant's business.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/offers/{id}` (getOffer)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): OfferDetail
    {
        return OfferDetail::fromArray($this->transport->request('GET', Path::expand('/api/v2/offers/{id}', ['id' => $id]))->object());
    }

    /**
     * Apply for an offer.
     *
     * #### Who can call
     *
     * Callers who can see the offer (see getOffer) and are the applicant, a member of the merchant's business, or a superuser; staff need the apply permission.
     *
     * #### Behaviour
     *
     * Saves the applicant's details sent (merged into the lead's, field by field) and sends the application to the lender in the background; the offer moves to `applying`. Only for lenders applied to on this site: offers `offered`, or `otp_valid` for lenders that verify a one-time passcode first. The fields the lender requires (`apply_fields` in getOffer) must be present once the changes are applied; a debit card, when required, must be in the request. Offers made for an order, without an application, can't be applied for. `task_id` follows the application with getTask; the offer's status gives the outcome.
     *
     * #### Side effects
     *
     * Updates the lead's sections and the applicant's primary phone and address. May look up the phone's line type and the card's type, which can take a moment. Queues the application in the background, which updates the offer and lead and may create a loan. The card is passed to the lender, not stored.
     *
     * #### Idempotency
     *
     * Not idempotent: once `applying`, repeating is refused.
     *
     * `POST /api/v2/offers/{id}/apply` (applyOffer)
     *
     * @param OfferApply|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function apply(string $id, OfferApply|array $body = []): OfferDetailWithTask
    {
        return OfferDetailWithTask::fromArray($this->transport->request('POST', Path::expand('/api/v2/offers/{id}/apply', ['id' => $id]), body: $body)->object());
    }

    /**
     * Report a lender SDK's authentication.
     *
     * #### Who can call
     *
     * Callers who can see the offer (see getOffer) and are the applicant, a member of the merchant's business, or a superuser; staff need the SDK permission.
     *
     * #### Behaviour
     *
     * For lenders whose SDK runs in the customer's browser, while the offer is `existing`: passes what the SDK reported to the lender's integration. For some lenders this replaces the offer with new ones, so nothing is returned: list the lead's offers afterwards.
     *
     * #### Side effects
     *
     * Calls the lender synchronously; may create offers and delete this one, and records the SDK's report on the lead.
     *
     * #### Idempotency
     *
     * Not idempotent.
     *
     * `POST /api/v2/offers/{id}/sdk-auth` (sdkAuthOffer)
     *
     * @param SDKAuthInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function sdkAuth(string $id, SDKAuthInput|array $body): void
    {
        $this->transport->request('POST', Path::expand('/api/v2/offers/{id}/sdk-auth', ['id' => $id]), body: $body);
    }

    /**
     * Report a lender SDK's result.
     *
     * #### Who can call
     *
     * Callers who can see the offer (see getOffer) and are the applicant, a member of the merchant's business, or a superuser; staff need the SDK permission.
     *
     * #### Behaviour
     *
     * For lenders whose SDK runs in the customer's browser, while the offer is `offered`: passes the SDK's result to the lender's integration, which updates the offer and may create a loan and an order. The offer's status is whatever the lender's integration set.
     *
     * #### Side effects
     *
     * Calls the lender synchronously; may update the offer, create a loan and an order, and records the SDK's report.
     *
     * #### Idempotency
     *
     * Not idempotent.
     *
     * `POST /api/v2/offers/{id}/sdk-callback` (sdkCallbackOffer)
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
    public function sdkCallback(string $id, SDKCallbackInput|array $body): OfferDetail
    {
        return OfferDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/offers/{id}/sdk-callback', ['id' => $id]), body: $body)->object());
    }

    /**
     * Get parameters for a lender's SDK.
     *
     * #### Who can call
     *
     * Callers who can see the offer (see getOffer) and are the applicant, a member of the merchant's business, or a superuser; staff need the SDK permission.
     *
     * #### Behaviour
     *
     * For lenders whose SDK runs in the customer's browser, while the offer is `existing` or `offered`: the parameters to start it with, as the lender's integration gives them (e.g. a session token), or null.
     *
     * #### Side effects
     *
     * Calls the lender synchronously (e.g. for a session token).
     *
     * #### Idempotency
     *
     * Safe to repeat; each call may get a new session token.
     *
     * `GET /api/v2/offers/{id}/sdk-params` (getOfferSdkParams)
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
        $response = $this->transport->request('GET', Path::expand('/api/v2/offers/{id}/sdk-params', ['id' => $id]));

        return $response->data === null ? null : $response->object();
    }

    /**
     * Send the customer a one-time passcode.
     *
     * #### Who can call
     *
     * Callers who can see the offer (see getOffer) and are the applicant, a member of the merchant's business, or a superuser; staff need the passcode permission.
     *
     * #### Behaviour
     *
     * For lenders that verify the customer with a one-time passcode before applying, while the offer is `offered` or `otp_sent`: asks the lender to send a code by email or text. The offer moves to `otp_sent` even if the lender reports a problem, as in v1; its `errors` say what went wrong.
     *
     * #### Side effects
     *
     * Calls the lender synchronously, which sends the code.
     *
     * #### Idempotency
     *
     * Not idempotent: each call sends a new code.
     *
     * `POST /api/v2/offers/{id}/send-otp` (sendOfferOtp)
     *
     * @param SendOTPInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function sendOtp(string $id, SendOTPInput|array $body): OfferDetail
    {
        return OfferDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/offers/{id}/send-otp', ['id' => $id]), body: $body)->object());
    }

    /**
     * Check the customer's one-time passcode.
     *
     * #### Who can call
     *
     * Callers who can see the offer (see getOffer) and are the applicant, a member of the merchant's business, or a superuser; staff need the passcode permission.
     *
     * #### Behaviour
     *
     * While the offer is `otp_sent`: checks the code with the lender. The code must have as many characters as the lender sends (4 or 6, depending on the lender). A correct code moves the offer to `otp_valid`, ready for applyOffer; a wrong or expired one is a field error on `code` with the lender's message.
     *
     * #### Side effects
     *
     * Calls the lender synchronously; saves its errors on the offer.
     *
     * #### Idempotency
     *
     * Not idempotent: once `otp_valid`, repeating is refused.
     *
     * `POST /api/v2/offers/{id}/validate-otp` (validateOfferOtp)
     *
     * @param ValidateOTPInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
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
    public function validateOtp(string $id, ValidateOTPInput|array $body): OfferDetail
    {
        return OfferDetail::fromArray($this->transport->request('POST', Path::expand('/api/v2/offers/{id}/validate-otp', ['id' => $id]), body: $body)->object());
    }
}
