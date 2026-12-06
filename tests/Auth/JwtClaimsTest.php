<?php

declare(strict_types=1);

namespace PayPossible\Tests\Auth;

use PayPossible\Auth\JwtClaims;
use PayPossible\Tests\Fixtures\Jwt;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(JwtClaims::class)]
final class JwtClaimsTest extends TestCase
{
    public function testReadsExpiryAndOriginalIssueTime(): void
    {
        $claims = JwtClaims::fromToken(Jwt::expiringAt(1_800_000_000, 1_799_990_000));

        self::assertSame(1_800_000_000, $claims->expiresAt);
        self::assertSame(1_799_990_000, $claims->originalIssuedAt);
    }

    public function testMissingClaimsAreNull(): void
    {
        $claims = JwtClaims::fromToken(Jwt::make(['username' => 'ann']));

        self::assertNull($claims->expiresAt);
        self::assertNull($claims->originalIssuedAt);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function unreadableTokens(): iterable
    {
        yield 'not a JWT' => ['abc'];
        yield 'two parts' => ['a.b'];
        yield 'payload not base64' => ['a.!!!.c'];
        yield 'payload not JSON' => ['a.' . rtrim(base64_encode('nope'), '=') . '.c'];
        yield 'payload not an object' => ['a.' . rtrim(base64_encode('42'), '=') . '.c'];
        yield 'exp is a string' => [Jwt::make(['exp' => '1800000000'])];
    }

    #[DataProvider('unreadableTokens')]
    public function testUnreadableTokensGiveNulls(string $token): void
    {
        $claims = JwtClaims::fromToken($token);

        self::assertNull($claims->expiresAt);
        self::assertNull($claims->originalIssuedAt);
    }
}
