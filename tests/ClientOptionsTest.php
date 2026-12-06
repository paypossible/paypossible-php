<?php

declare(strict_types=1);

namespace PayPossible\Tests;

use InvalidArgumentException;
use PayPossible\ClientOptions;
use PayPossible\Environment;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ClientOptions::class)]
final class ClientOptionsTest extends TestCase
{
    public function testDefaultsToProduction(): void
    {
        self::assertSame('https://app.paypossible.com', (new ClientOptions())->baseUri);
    }

    public function testForEnvironmentUsesItsBaseUri(): void
    {
        self::assertSame('https://app-staging.paypossible.com', ClientOptions::forEnvironment(Environment::Staging)->baseUri);
    }

    public function testTrailingSlashIsRemoved(): void
    {
        self::assertSame('http://localhost:8000', (new ClientOptions('http://localhost:8000/'))->baseUri);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidBaseUris(): iterable
    {
        yield 'no scheme' => ['app.paypossible.com'];
        yield 'ftp' => ['ftp://app.paypossible.com'];
        yield 'no host' => ['https://'];
        yield 'query' => ['https://app.paypossible.com?x=1'];
        yield 'credentials' => ['https://user:pass@app.paypossible.com'];
        yield 'empty' => [''];
    }

    #[DataProvider('invalidBaseUris')]
    public function testRejectsInvalidBaseUri(string $baseUri): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ClientOptions($baseUri);
    }

    public function testRejectsControlCharactersInUserAgent(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ClientOptions(userAgent: "my-app\r\nX-Evil: 1");
    }
}
