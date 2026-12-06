<?php

declare(strict_types=1);

namespace PayPossible\Tests\Support;

use PayPossible\Exception\UnexpectedResponseException;
use PayPossible\Support\Created;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;
use PayPossible\Tests\Fixtures\Color;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Hydrator::class)]
#[CoversClass(Created::class)]
final class HydratorTest extends TestCase
{
    public function testReadsScalars(): void
    {
        $data = ['s' => 'x', 'i' => 3, 'b' => false];

        self::assertSame('x', Hydrator::string($data, 's', 'T'));
        self::assertSame(3, Hydrator::int($data, 'i', 'T'));
        self::assertFalse(Hydrator::bool($data, 'b', 'T'));
    }

    public function testNullableReadersReturnNullForMissingOrNull(): void
    {
        $data = ['n' => null];

        self::assertNull(Hydrator::nullableString($data, 'n', 'T'));
        self::assertNull(Hydrator::nullableString($data, 'missing', 'T'));
        self::assertNull(Hydrator::nullableInt($data, 'n', 'T'));
        self::assertNull(Hydrator::nullableBool($data, 'n', 'T'));
        self::assertNull(Hydrator::nullableDateTime($data, 'n', 'T'));
        self::assertNull(Hydrator::nullableDate($data, 'n', 'T'));
        self::assertNull(Hydrator::nullableMoney($data, 'n', 'T'));
        self::assertNull(Hydrator::nullableEnum($data, 'n', 'T', Color::class));
        self::assertNull(Hydrator::nullableObject($data, 'n', 'T', static fn(array $a): array => $a));
        self::assertNull(Hydrator::nullableObjectList($data, 'n', 'T', static fn(array $a): array => $a));
        self::assertNull(Hydrator::nullableMap($data, 'n', 'T'));
    }

    public function testRequiredReaderThrowsNamingTheField(): void
    {
        $this->expectException(UnexpectedResponseException::class);
        $this->expectExceptionMessage('Lead.id is missing or null in the response.');

        Hydrator::string([], 'id', 'Lead');
    }

    public function testRequiredReaderThrowsOnNull(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        Hydrator::bool(['is_shopify' => null], 'is_shopify', 'Lead');
    }

    /**
     * @return iterable<string, array{callable(): mixed, string}>
     */
    public static function wrongTypes(): iterable
    {
        yield 'string given int' => [static fn() => Hydrator::string(['k' => 1], 'k', 'T'), 'T.k should be a string, got int.'];
        yield 'int given string' => [static fn() => Hydrator::int(['k' => '1'], 'k', 'T'), 'T.k should be an integer, got "1".'];
        yield 'int given float' => [static fn() => Hydrator::int(['k' => 1.5], 'k', 'T'), 'T.k should be an integer, got float.'];
        yield 'bool given int' => [static fn() => Hydrator::bool(['k' => 1], 'k', 'T'), 'T.k should be a boolean, got int.'];
        yield 'datetime given garbage' => [static fn() => Hydrator::dateTime(['k' => 'yesterday'], 'k', 'T'), 'T.k should be an ISO 8601 datetime, got "yesterday".'];
        yield 'datetime without offset' => [static fn() => Hydrator::dateTime(['k' => '2026-12-02T15:04:05'], 'k', 'T'), 'should be an ISO 8601 datetime'];
        yield 'date given datetime' => [static fn() => Hydrator::date(['k' => '2026-12-02T00:00:00+00:00'], 'k', 'T'), 'should be a YYYY-MM-DD date'];
        yield 'date out of range' => [static fn() => Hydrator::date(['k' => '2026-02-30'], 'k', 'T'), 'should be a YYYY-MM-DD date'];
        yield 'money given string' => [static fn() => Hydrator::money(['k' => '1.00'], 'k', 'T'), 'T.k should be an object, got "1.00".'];
        yield 'money with bad amount' => [static fn() => Hydrator::money(['k' => ['amount' => 'x']], 'k', 'T'), 'T.k is not a valid money object'];
        yield 'enum given int' => [static fn() => Hydrator::enum(['k' => 1], 'k', 'T', Color::class), 'T.k should be a string, got int.'];
        yield 'map given list' => [static fn() => Hydrator::map(['k' => [1, 2]], 'k', 'T'), 'T.k should be an object, got array.'];
        yield 'object list given map' => [static fn() => Hydrator::objectList(['k' => ['a' => []]], 'k', 'T', static fn(array $a): array => $a), 'T.k should be a list'];
        yield 'object list item given scalar' => [static fn() => Hydrator::objectList(['k' => ['x']], 'k', 'T', static fn(array $a): array => $a), 'T.k.0 should be an object'];
    }

    /**
     * @param callable(): mixed $read
     */
    #[DataProvider('wrongTypes')]
    public function testWrongTypeThrows(callable $read, string $message): void
    {
        $this->expectException(UnexpectedResponseException::class);
        $this->expectExceptionMessage($message);

        $read();
    }

    public function testReadsDatetimeWithMicrosecondsAndOffset(): void
    {
        $value = Hydrator::dateTime(['k' => '2026-12-02T15:04:05.123456-05:00'], 'k', 'T');

        self::assertSame('2026-12-02T15:04:05.123456-05:00', $value->format('Y-m-d\TH:i:s.uP'));
    }

    public function testReadsDatetimeWithoutFractionAndWithZ(): void
    {
        self::assertSame(
            '2026-12-02T15:04:05+00:00',
            Hydrator::dateTime(['k' => '2026-12-02T15:04:05Z'], 'k', 'T')->format(DATE_ATOM),
        );
    }

    public function testReadsDateAtMidnight(): void
    {
        $value = Hydrator::date(['k' => '1990-01-31'], 'k', 'T');

        self::assertSame('1990-01-31 00:00:00', $value->format('Y-m-d H:i:s'));
    }

    public function testReadsMoney(): void
    {
        $money = Hydrator::money(['k' => ['amount' => '125.50', 'currency' => 'USD']], 'k', 'T');

        self::assertTrue($money->equals(Money::of('125.50')));
    }

    public function testKnownEnumValueBecomesCase(): void
    {
        self::assertSame(Color::Red, Hydrator::enum(['k' => 'red'], 'k', 'T', Color::class));
    }

    public function testUnknownEnumValueStaysString(): void
    {
        self::assertSame('green', Hydrator::enum(['k' => 'green'], 'k', 'T', Color::class));
    }

    public function testObjectUsesFactory(): void
    {
        $value = Hydrator::object(['k' => ['id' => 'a']], 'k', 'T', static fn(array $a): string => 'built:' . json_encode($a));

        self::assertSame('built:{"id":"a"}', $value);
    }

    public function testObjectListUsesFactoryPerItem(): void
    {
        $value = Hydrator::objectList(['k' => [['n' => 1], ['n' => 2]]], 'k', 'T', static fn(array $a): mixed => $a['n'] ?? null);

        self::assertSame([1, 2], $value);
    }

    public function testEmptyListIsAList(): void
    {
        self::assertSame([], Hydrator::objectList(['k' => []], 'k', 'T', static fn(array $a): array => $a));
    }

    public function testMapAcceptsEmptyObject(): void
    {
        self::assertSame([], Hydrator::map(['k' => []], 'k', 'T'));
        self::assertSame(['personal' => ['ssn' => true]], Hydrator::map(['k' => ['personal' => ['ssn' => true]]], 'k', 'T'));
    }

    public function testMixedReturnsAnyValue(): void
    {
        self::assertSame([1, 'a'], Hydrator::mixed(['k' => [1, 'a']], 'k'));
        self::assertNull(Hydrator::mixed([], 'k'));
    }

    public function testExtraReturnsUnknownKeys(): void
    {
        self::assertSame(['new_field' => 1], Hydrator::extra(['id' => 'a', 'new_field' => 1], ['id', 'code']));
    }

    public function testCreatedHoldsValueAndFlag(): void
    {
        $created = new Created('order', true);

        self::assertSame('order', $created->value);
        self::assertTrue($created->created);
    }
}
