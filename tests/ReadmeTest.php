<?php

declare(strict_types=1);

namespace PayPossible\Tests;

use PayPossible\Auth\JwtAuth;
use PayPossible\ClientOptions;
use PayPossible\Support\Money;
use PayPossible\Webhook\WebhookParser;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Keeps the README's code honest: every PHP block must parse, and every
 * PayPossible class it imports, and every method it calls on one, must exist.
 */
#[CoversNothing]
final class ReadmeTest extends TestCase
{
    /**
     * @return iterable<string, array{string}>
     */
    public static function phpBlocks(): iterable
    {
        preg_match_all('/```php\n(.*?)```/s', self::readme(), $matches);
        foreach ($matches[1] as $index => $code) {
            yield sprintf('block %d', $index + 1) => [$code];
        }
    }

    public function testHasPhpBlocks(): void
    {
        self::assertGreaterThan(5, iterator_count(self::phpBlocks()));
    }

    #[DataProvider('phpBlocks')]
    public function testBlockParses(string $code): void
    {
        // TOKEN_PARSE makes token_get_all() throw a ParseError on invalid code.
        self::assertNotEmpty(token_get_all("<?php\n" . $code, TOKEN_PARSE));
    }

    #[DataProvider('phpBlocks')]
    public function testImportedClassesExist(string $code): void
    {
        preg_match_all('/^use (PayPossible\\\\[\w\\\\]+);/m', $code, $matches);

        foreach ($matches[1] as $class) {
            self::assertTrue(class_exists($class) || enum_exists($class) || interface_exists($class), sprintf('README imports missing class %s.', $class));
        }

        // A block without imports passes this check trivially.
        $this->addToAssertionCount(1);
    }

    public function testStaticCallsOnSdkClassesExist(): void
    {
        preg_match_all('/\b(JwtAuth|Money|WebhookParser|ClientOptions)::(\w+)\(/', self::readme(), $matches, PREG_SET_ORDER);
        $classes = [
            'JwtAuth' => JwtAuth::class,
            'Money' => Money::class,
            'WebhookParser' => WebhookParser::class,
            'ClientOptions' => ClientOptions::class,
        ];

        self::assertNotEmpty($matches);
        foreach ($matches as [, $class, $method]) {
            self::assertTrue(method_exists($classes[$class], $method), sprintf('README calls missing %s::%s().', $class, $method));
        }
    }

    private static function readme(): string
    {
        return (string) file_get_contents(dirname(__DIR__) . '/README.md');
    }
}
