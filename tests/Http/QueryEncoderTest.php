<?php

declare(strict_types=1);

namespace PayPossible\Tests\Http;

use DateTimeImmutable;
use InvalidArgumentException;
use PayPossible\Http\QueryEncoder;
use PayPossible\Support\Omit;
use PayPossible\Tests\Fixtures\Color;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;

#[CoversClass(QueryEncoder::class)]
final class QueryEncoderTest extends TestCase
{
    public function testEmptyParamsGiveEmptyString(): void
    {
        self::assertSame('', QueryEncoder::encode([]));
    }

    public function testListsBecomeRepeatedKeys(): void
    {
        self::assertSame(
            'status=sent&status=approved',
            QueryEncoder::encode(['status' => ['sent', 'approved']]),
        );
    }

    public function testBooleansAreWrittenAsWords(): void
    {
        self::assertSame('count=true&primary=false', QueryEncoder::encode(['count' => true, 'primary' => false]));
    }

    public function testNullAndOmitAreLeftOut(): void
    {
        self::assertSame('page_size=10', QueryEncoder::encode([
            'cursor' => null,
            'page_size' => 10,
            'ordering' => Omit::Value,
        ]));
    }

    public function testEmptyListIsLeftOut(): void
    {
        self::assertSame('', QueryEncoder::encode(['status' => []]));
    }

    public function testEnumsAreWrittenAsTheirValue(): void
    {
        self::assertSame('color=red&color=blue', QueryEncoder::encode(['color' => [Color::Red, Color::Blue]]));
    }

    public function testDatetimesAreIso8601WithOffset(): void
    {
        $date = new DateTimeImmutable('2026-12-02T15:04:05.123456+00:00');

        self::assertSame(
            'date_created__gte=2026-12-02T15%3A04%3A05.123456%2B00%3A00',
            QueryEncoder::encode(['date_created__gte' => $date]),
        );
    }

    public function testValuesAreRfc3986Encoded(): void
    {
        self::assertSame('q=Ann%20Lee%26co', QueryEncoder::encode(['q' => 'Ann Lee&co']));
    }

    public function testKeyOrderIsPreserved(): void
    {
        self::assertSame('b=1&a=2', QueryEncoder::encode(['b' => 1, 'a' => 2]));
    }

    public function testAllowsFiftyValues(): void
    {
        $query = QueryEncoder::encode(['code' => array_map(strval(...), range(1, 50))]);

        self::assertSame(50, substr_count($query, 'code='));
    }

    public function testRejectsMoreThanFiftyValues(): void
    {
        $this->expectException(InvalidArgumentException::class);

        QueryEncoder::encode(['code' => array_map(strval(...), range(1, 51))]);
    }

    public function testRejectsMaps(): void
    {
        $this->expectException(InvalidArgumentException::class);

        QueryEncoder::encode(['status' => ['a' => 'sent']]);
    }

    public function testRejectsUnsupportedValues(): void
    {
        $this->expectException(InvalidArgumentException::class);

        QueryEncoder::encode(['q' => new stdClass()]);
    }
}
