<?php

declare(strict_types=1);

namespace PayPossible\Tests\Auth;

use PayPossible\Auth\Anonymous;
use PayPossible\Tests\Fixtures\Http;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Anonymous::class)]
final class AnonymousTest extends TestCase
{
    public function testAddsNoAuthorizationHeader(): void
    {
        $request = (new Anonymous())->authenticate(Http::request());

        self::assertFalse($request->hasHeader('Authorization'));
    }
}
