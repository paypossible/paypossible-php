<?php

declare(strict_types=1);

namespace PayPossible\Tests\Support;

use InvalidArgumentException;
use PayPossible\Support\Money;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Money::class)]
final class MoneyTest extends TestCase
{
    /**
     * @return iterable<string, array{int|string, string}>
     */
    public static function validAmounts(): iterable
    {
        yield 'one decimal' => ['125.5', '125.50'];
        yield 'two decimals' => ['125.50', '125.50'];
        yield 'integer' => [1000, '1000.00'];
        yield 'integer string' => ['1000', '1000.00'];
        yield 'negative' => ['-3', '-3.00'];
        yield 'trailing zeros' => ['1.230', '1.23'];
        yield 'leading zeros' => ['007.10', '7.10'];
        yield 'zero' => [0, '0.00'];
        yield 'negative zero' => ['-0.00', '0.00'];
        yield 'large' => ['123456789012345678901234567890.99', '123456789012345678901234567890.99'];
    }

    #[DataProvider('validAmounts')]
    public function testOfNormalizesToTwoDecimalPlaces(int|string $input, string $expected): void
    {
        self::assertSame($expected, Money::of($input)->amount);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidAmounts(): iterable
    {
        yield 'three significant decimals' => ['1.234'];
        yield 'not a number' => ['abc'];
        yield 'empty' => [''];
        yield 'exponent' => ['1e3'];
        yield 'trailing dot' => ['1.'];
        yield 'thousands separator' => ['1,000.00'];
        yield 'plus sign' => ['+1.00'];
        yield 'whitespace' => [' 1.00'];
    }

    #[DataProvider('invalidAmounts')]
    public function testOfRejectsInvalidAmounts(string $input): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::of($input);
    }

    public function testOfRejectsCurrenciesOtherThanUsd(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::of('1', 'EUR');
    }

    public function testCurrencyDefaultsToUsd(): void
    {
        self::assertSame('USD', Money::of('1')->currency);
    }

    public function testDollarsCreatesWholeDollarAmount(): void
    {
        self::assertSame('2500.00', Money::dollars(2500)->amount);
    }

    public function testJsonShapeMatchesApi(): void
    {
        self::assertSame(
            '{"amount":"125.50","currency":"USD"}',
            json_encode(Money::of('125.5'), JSON_THROW_ON_ERROR),
        );
    }

    public function testFromArrayReadsApiShape(): void
    {
        $money = Money::fromArray(['amount' => '125.50', 'currency' => 'USD']);

        self::assertTrue($money->equals(Money::of('125.50')));
    }

    public function testFromArrayDefaultsMissingCurrencyToUsd(): void
    {
        self::assertSame('USD', Money::fromArray(['amount' => '1.00'])->currency);
    }

    public function testFromArrayRejectsMissingAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::fromArray(['currency' => 'USD']);
    }

    public function testFromArrayRejectsFloatAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Money::fromArray(['amount' => 1.5]);
    }

    public function testIsWholeDollars(): void
    {
        self::assertTrue(Money::of('1000')->isWholeDollars());
        self::assertFalse(Money::of('1000.01')->isWholeDollars());
    }

    public function testIsNegative(): void
    {
        self::assertTrue(Money::of('-1')->isNegative());
        self::assertFalse(Money::of('1')->isNegative());
    }

    public function testEqualsComparesNormalizedAmounts(): void
    {
        self::assertTrue(Money::of('1.5')->equals(Money::of('1.50')));
        self::assertFalse(Money::of('1.5')->equals(Money::of('1.51')));
    }

    public function testStringValueIsTheAmount(): void
    {
        self::assertSame('125.50', (string) Money::of('125.5'));
    }
}
