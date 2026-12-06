<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\AccountLockedException;
use PayPossible\Exception\BadRequestException;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\RateLimitedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\UnsupportedMediaTypeException;
use PayPossible\Exception\ValidationException;
use PayPossible\Http\Transport;
use PayPossible\Model\Token;
use PayPossible\Request\TokenCreate;
use PayPossible\Request\TokenInput;

/**
 * The tokens operations of the PayPossible API.
 */
final class Tokens
{
    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * Log in for a JWT.
     *
     * #### Who can call
     *
     * Anyone: credentials sent with the request are ignored. Limited to 10 requests a minute per client IP address; after 5 failed logins an account is locked for an hour.
     *
     * #### Behaviour
     *
     * Checks the username (or email address) and password and returns a JWT for the user. It lasts 1 hour and can be refreshed with `refreshToken` for 7 days. Wrong credentials and a disabled account fail with `{"non_field_errors": [...]}`, e.g. `["Unable to log in with provided credentials."]`; a locked account with 403 `account_locked`. Tokens are the same as v1's `/api/token/` endpoints issue, and either version's tokens work with both.
     *
     * #### Side effects
     *
     * Records failed logins, which lock the account after 5.
     *
     * #### Idempotency
     *
     * Each call issues a new token.
     *
     * `POST /api/v2/token` (createToken)
     *
     * @param TokenCreate|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws AccountLockedException `account_locked`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws RateLimitedException `throttled`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function create(TokenCreate|array $body): Token
    {
        return Token::fromArray($this->transport->request('POST', '/api/v2/token', body: $body)->object());
    }

    /**
     * Refresh a JWT.
     *
     * #### Who can call
     *
     * Anyone: credentials sent with the request are ignored.
     *
     * #### Behaviour
     *
     * Returns a new JWT for the token's user, lasting another hour. A token can be refreshed, and its refreshed tokens in turn, for 7 days after the login that issued the first one; after that it fails with `refresh_expired` on `token`. A token that can't be used fails on `token` with `token_expired`, `token_invalid`, `token_blacklisted`, `user_not_found` or `account_disabled`. Tokens are the same as v1's `/api/token/` endpoints issue, and either version's tokens work with both.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Each call issues a new token; the old one stays valid.
     *
     * `POST /api/v2/token/refresh` (refreshToken)
     *
     * @param TokenInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function refresh(TokenInput|array $body): Token
    {
        return Token::fromArray($this->transport->request('POST', '/api/v2/token/refresh', body: $body)->object());
    }

    /**
     * Check a JWT.
     *
     * #### Who can call
     *
     * Anyone: credentials sent with the request are ignored.
     *
     * #### Behaviour
     *
     * Returns the token unchanged if it can be used: correctly signed, not expired (allowing 15 minutes of clock skew), not revoked, and for an active user. A token that can't be used fails on `token` with `token_expired`, `token_invalid`, `token_blacklisted`, `user_not_found` or `account_disabled`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe to repeat.
     *
     * `POST /api/v2/token/verify` (verifyToken)
     *
     * @param TokenInput|array<mixed> $body an array is sent as-is, for fields newer than this SDK
     * @throws ValidationException field errors; see errors()
     * @throws BadRequestException `parse_error`
     * @throws UnsupportedMediaTypeException `unsupported_media_type`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function verify(TokenInput|array $body): Token
    {
        return Token::fromArray($this->transport->request('POST', '/api/v2/token/verify', body: $body)->object());
    }
}
