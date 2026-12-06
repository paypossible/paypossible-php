<?php

declare(strict_types=1);

namespace PayPossible\Tests\Http;

use ArrayObject;
use DateTimeImmutable;
use InvalidArgumentException;
use JsonException;
use JsonSerializable;
use PayPossible\Http\JsonEncoder;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;
use PayPossible\Tests\Fixtures\Color;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(JsonEncoder::class)]
final class JsonEncoderTest extends TestCase
{
    public function testOmittedKeysAreLeftOutAndNullIsKept(): void
    {
        self::assertSame(
            '{"callback_url":null}',
            JsonEncoder::encode(['amount' => Omit::Value, 'callback_url' => null]),
        );
    }

    public function testNestedOmittedKeysAreLeftOut(): void
    {
        self::assertSame(
            '{"personal":{"first_name":"Ann"}}',
            JsonEncoder::encode(['personal' => ['first_name' => 'Ann', 'ssn' => Omit::Value]]),
        );
    }

    public function testEmptyPayloadIsAnObject(): void
    {
        self::assertSame('{}', JsonEncoder::encode([]));
    }

    public function testMapWithEveryFieldOmittedIsAnObject(): void
    {
        self::assertSame(
            '{"personal":{}}',
            JsonEncoder::encode(['personal' => ['email' => Omit::Value]]),
        );
    }

    public function testEmptyNestedListStaysAList(): void
    {
        self::assertSame('{"items":[]}', JsonEncoder::encode(['items' => []]));
    }

    public function testJsonSerializableWithNoFieldsIsAnObject(): void
    {
        $empty = new class implements JsonSerializable {
            /** @return array<string, mixed> */
            public function jsonSerialize(): array
            {
                return ['offer_id' => Omit::Value];
            }
        };

        self::assertSame('{}', JsonEncoder::encode($empty));
    }

    public function testMoneyIsAnAmountObject(): void
    {
        self::assertSame(
            '{"amount":{"amount":"2500.00","currency":"USD"}}',
            JsonEncoder::encode(['amount' => Money::dollars(2500)]),
        );
    }

    public function testEnumsAreTheirValue(): void
    {
        self::assertSame('{"color":"red"}', JsonEncoder::encode(['color' => Color::Red]));
    }

    public function testDatetimesAreIso8601WithOffset(): void
    {
        self::assertSame(
            '{"at":"2026-12-02T15:04:05.000000+00:00"}',
            JsonEncoder::encode(['at' => new DateTimeImmutable('2026-12-02T15:04:05+00:00')]),
        );
    }

    public function testSlashesAndUnicodeAreNotEscaped(): void
    {
        self::assertSame(
            '{"url":"https://example.com/done","name":"Zoë"}',
            JsonEncoder::encode(['url' => 'https://example.com/done', 'name' => 'Zoë']),
        );
    }

    public function testFloatsKeepTheirFraction(): void
    {
        self::assertSame('{"n":1.0}', JsonEncoder::encode(['n' => 1.0]));
    }

    public function testListsAreReindexedAfterOmittingItems(): void
    {
        self::assertSame('{"ids":["a","b"]}', JsonEncoder::encode(['ids' => ['a', Omit::Value, 'b']]));
    }

    public function testRejectsBareOmit(): void
    {
        $this->expectException(InvalidArgumentException::class);

        JsonEncoder::encode(Omit::Value);
    }

    public function testRejectsUnsupportedObjects(): void
    {
        $this->expectException(InvalidArgumentException::class);

        JsonEncoder::encode(['handle' => new ArrayObject()]);
    }

    public function testRejectsInvalidUtf8(): void
    {
        $this->expectException(InvalidArgumentException::class);

        JsonEncoder::encode(['name' => "\xB1\x31"]);
    }

    public function testDecodeReturnsArrays(): void
    {
        self::assertSame(['detail' => 'Not found.', 'code' => 'not_found'], JsonEncoder::decode('{"detail":"Not found.","code":"not_found"}'));
    }

    public function testDecodeKeepsLargeIntegersAsStrings(): void
    {
        self::assertSame(['n' => '123456789012345678901234567890'], JsonEncoder::decode('{"n":123456789012345678901234567890}'));
    }

    public function testDecodeThrowsOnInvalidJson(): void
    {
        $this->expectException(JsonException::class);

        JsonEncoder::decode('<html>');
    }
}
