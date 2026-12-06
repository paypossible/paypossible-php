<?php

declare(strict_types=1);

namespace PayPossible\Tests\Auth;

use InvalidArgumentException;
use PayPossible\Auth\TokenAuth;
use PayPossible\Tests\Fixtures\Http;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(TokenAuth::class)]
final class TokenAuthTest extends TestCase
{
    public function testSetsTokenAuthorizationHeader(): void
    {
        $request = (new TokenAuth('abc123'))->authenticate(Http::request());

        self::assertSame(['Token abc123'], $request->getHeader('Authorization'));
    }

    public function testReplacesAnExistingAuthorizationHeader(): void
    {
        $request = (new TokenAuth('abc123'))->authenticate(Http::request()->withHeader('Authorization', 'Basic xyz'));

        self::assertSame(['Token abc123'], $request->getHeader('Authorization'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidTokens(): iterable
    {
        yield 'empty' => [''];
        yield 'space' => ['abc 123'];
        yield 'CRLF injection' => ["abc\r\nX-Evil: 1"];
        yield 'tab' => ["abc\t"];
        yield 'NUL' => ["abc\0"];
    }

    #[DataProvider('invalidTokens')]
    public function testRejectsInvalidTokens(string $token): void
    {
        $this->expectException(InvalidArgumentException::class);

        new TokenAuth($token);
    }

    public function testDebugOutputHidesTheToken(): void
    {
        $auth = new TokenAuth('super-secret-token');

        self::assertStringNotContainsString('super-secret-token', print_r($auth, true));

        ob_start();
        var_dump($auth);
        $dump = (string) ob_get_clean();
        self::assertStringNotContainsString('super-secret-token', $dump);
    }
}
