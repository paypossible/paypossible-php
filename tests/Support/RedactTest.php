<?php

declare(strict_types=1);

namespace PayPossible\Tests\Support;

use PayPossible\Support\Omit;
use PayPossible\Support\Redact;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Redact::class)]
final class RedactTest extends TestCase
{
    public function testMasksAValue(): void
    {
        self::assertSame('[redacted]', Redact::value('123456789'));
        self::assertSame('[redacted]', Redact::value(''));
        self::assertSame('[redacted]', Redact::value(['nested' => 'secret']));
    }

    public function testKeepsNullAndOmitVisible(): void
    {
        self::assertNull(Redact::value(null));
        self::assertSame(Omit::Value, Redact::value(Omit::Value));
    }
}
