<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

/**
 * Builds unsigned JWT-shaped strings for tests.
 */
final class Jwt
{
    /**
     * @param array<string, mixed> $payload
     */
    public static function make(array $payload): string
    {
        return self::encode(['typ' => 'JWT', 'alg' => 'HS256']) . '.' . self::encode($payload) . '.signature';
    }

    public static function expiringAt(int $exp, ?int $originalIssuedAt = null, string $user = 'ann'): string
    {
        return self::make(array_filter(['username' => $user, 'exp' => $exp, 'orig_iat' => $originalIssuedAt], static fn(mixed $v): bool => $v !== null));
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function encode(array $data): string
    {
        return rtrim(strtr(base64_encode(json_encode($data, JSON_THROW_ON_ERROR)), '+/', '-_'), '=');
    }
}
