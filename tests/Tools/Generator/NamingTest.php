<?php

declare(strict_types=1);

namespace PayPossible\Tests\Tools\Generator;

use PayPossible\Tools\Generator\Naming;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(Naming::class)]
final class NamingTest extends TestCase
{
    /**
     * @return iterable<array{string, string}>
     */
    public static function camelCases(): iterable
    {
        yield ['callback_url', 'callbackUrl'];
        yield ['date_created__gte', 'dateCreatedGte'];
        yield ['id', 'id'];
        yield ['count_capped', 'countCapped'];
        yield ['is_admin', 'isAdmin'];
        yield ['ssn', 'ssn'];
    }

    #[DataProvider('camelCases')]
    public function testCamel(string $input, string $expected): void
    {
        self::assertSame($expected, Naming::camel($input));
    }

    /**
     * @return iterable<array{string, string}>
     */
    public static function enumCases(): iterable
    {
        yield 'snake' => ['selected_offer', 'SelectedOffer'];
        yield 'hyphen' => ['bi-week', 'BiWeek'];
        yield 'camel' => ['soleProprietorship', 'SoleProprietorship'];
        yield 'pascal' => ['SelfEmployed', 'SelfEmployed'];
        yield 'pascal words' => ['OtherNonTaxableIncome', 'OtherNonTaxableIncome'];
        yield 'all caps' => ['AL', 'AL'];
        yield 'empty' => ['', 'Undetermined'];
        yield 'single word' => ['llc', 'Llc'];
    }

    #[DataProvider('enumCases')]
    public function testEnumCase(string $value, string $expected): void
    {
        self::assertSame($expected, Naming::enumCase($value));
    }

    public function testOrderingCase(): void
    {
        self::assertSame('DateCreatedDesc', Naming::orderingCase('-date_created'));
        self::assertSame('DateCreatedAsc', Naming::orderingCase('date_created'));
        self::assertSame('NameAsc', Naming::orderingCase('name'));
    }

    public function testPascal(): void
    {
        self::assertSame('Otp', Naming::pascal('otp'));
        self::assertSame('ListBusinessUsers', Naming::pascal('listBusinessUsers'));
    }

    public function testRejectsValuesWithoutLetters(): void
    {
        $this->expectException(RuntimeException::class);

        Naming::pascal('--');
    }

    public function testRejectsIdentifiersStartingWithDigit(): void
    {
        $this->expectException(RuntimeException::class);

        Naming::enumCase('300-579');
    }

    public function testAssertUniqueThrowsOnCollision(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('BiWeek');

        Naming::assertUnique(['BiWeek', 'Week', 'BiWeek'], 'TermUnit');
    }

    public function testAssertUniqueAcceptsDistinctNames(): void
    {
        $this->expectNotToPerformAssertions();

        Naming::assertUnique(['A', 'B'], 'X');
    }
}
