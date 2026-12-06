<?php

declare(strict_types=1);

namespace PayPossible\Auth;

use JsonException;

/**
 * The times inside a JWT, read without verifying its signature.
 *
 * The SDK only uses them to decide when to refresh a token; the API is what
 * checks tokens. A token that can't be read gives nulls, and is then simply
 * not refreshed ahead of time.
 */
final readonly class JwtClaims
{
    /**
     * @param ?int $expiresAt        Unix time the token expires (`exp`)
     * @param ?int $originalIssuedAt Unix time of the login that started its refresh chain (`orig_iat`)
     */
    public function __construct(
        public ?int $expiresAt,
        public ?int $originalIssuedAt,
    ) {}

    public static function fromToken(string $token): self
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return new self(null, null);
        }

        $json = base64_decode(strtr($parts[1], '-_', '+/'), true);
        if ($json === false) {
            return new self(null, null);
        }

        try {
            $payload = json_decode($json, true, 16, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return new self(null, null);
        }
        if (!is_array($payload)) {
            return new self(null, null);
        }

        return new self(
            is_int($payload['exp'] ?? null) ? $payload['exp'] : null,
            is_int($payload['orig_iat'] ?? null) ? $payload['orig_iat'] : null,
        );
    }
}
