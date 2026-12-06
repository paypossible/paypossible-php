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
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\AsLowAsOutput;
use PayPossible\Model\Merchant;
use PayPossible\Model\MerchantSearchResult;
use PayPossible\Query\ListMerchantsQuery;
use PayPossible\Request\AsLowAsInput;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;

/**
 * The merchants operations of the PayPossible API.
 */
final class Merchants
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * List merchants.
     *
     * #### Who can call
     *
     * Business and ISO accounts. Visible: active merchants of businesses the caller is a member or channel partner of; staff with the merchant view permission see all.
     *
     * #### Behaviour
     *
     * Lists visible merchants with their contact details.
     *
     * Ordering: `-date_created` (default), `date_created`, `name`, `-name`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/merchants` (listMerchants)
     *
     * @param ?ListMerchantsQuery $query filters, ordering and page size
     * @return Paginator<Merchant> the first page, already fetched; iterate for every result
     * @throws ValidationException field errors; see errors()
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `permission_denied`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function list(?ListMerchantsQuery $query = null): Paginator
    {
        $response = $this->transport->request('GET', '/api/v2/merchants', query: ($query ?? new ListMerchantsQuery())->toArray());

        return new Paginator($this->transport, Page::fromArray($response->object(), Merchant::fromArray(...)), Merchant::fromArray(...));
    }

    /**
     * Look up a merchant by its public code.
     *
     * #### Who can call
     *
     * Anyone: this is public, and credentials are ignored.
     *
     * #### Behaviour
     *
     * Returns an active merchant's public profile and the fields its lenders need to pre-qualify (`ping_fields`) and apply (`apply_fields`). Used by application forms and widgets.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only. Responses may be cached for an hour.
     *
     * `GET /api/v2/merchants/search/{code}` (searchMerchant)
     *
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function search(string $code): MerchantSearchResult
    {
        return MerchantSearchResult::fromArray($this->transport->request('GET', Path::expand('/api/v2/merchants/search/{code}', ['code' => $code]))->object());
    }

    /**
     * Estimate the lowest monthly payment for an amount.
     *
     * #### Who can call
     *
     * Anyone: this is public, and credentials are ignored.
     *
     * #### Behaviour
     *
     * Asks the merchant's lending programs, in priority order, for an "as low as" estimate for `amount`, and returns the first as an HTML snippet. If none offers one, fails with `as_low_as_unavailable`.
     *
     * #### Side effects
     *
     * Calls the lenders' services synchronously, which can take a few seconds. Nothing is stored.
     *
     * #### Idempotency
     *
     * Safe to repeat.
     *
     * `POST /api/v2/merchants/search/{code}/as-low-as` (getMerchantAsLowAs)
     *
     * @param AsLowAsInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws NotFoundException `not_found`, `as_low_as_unavailable`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function asLowAs(string $code, AsLowAsInput|array $body): AsLowAsOutput
    {
        return AsLowAsOutput::fromArray($this->transport->request('POST', Path::expand('/api/v2/merchants/search/{code}/as-low-as', ['code' => $code]), body: $body)->object());
    }

    /**
     * Get a merchant.
     *
     * #### Who can call
     *
     * Business and ISO accounts. Visible: active merchants of businesses the caller is a member or channel partner of; staff with the merchant view permission see all.
     *
     * #### Behaviour
     *
     * Returns a visible merchant with its contact details.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only.
     *
     * `GET /api/v2/merchants/{id}` (getMerchant)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws PermissionDeniedException `permission_denied`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Merchant
    {
        return Merchant::fromArray($this->transport->request('GET', Path::expand('/api/v2/merchants/{id}', ['id' => $id]))->object());
    }
}
