<?php

declare(strict_types=1);

namespace PayPossible\Tests\Http;

use InvalidArgumentException;
use PayPossible\Http\Path;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Path::class)]
final class PathTest extends TestCase
{
    public function testTemplateWithoutPlaceholdersIsUnchanged(): void
    {
        self::assertSame('/api/v2/leads', Path::expand('/api/v2/leads'));
    }

    public function testFillsPlaceholder(): void
    {
        self::assertSame(
            '/api/v2/leads/0f1e2d3c-4b5a-4968-8776-655443322110/ping',
            Path::expand('/api/v2/leads/{id}/ping', ['id' => '0f1e2d3c-4b5a-4968-8776-655443322110']),
        );
    }

    public function testEncodesEmailAddress(): void
    {
        self::assertSame(
            '/api/v2/emails/a%2Bb%40example.com/make-primary',
            Path::expand('/api/v2/emails/{email}/make-primary', ['email' => 'a+b@example.com']),
        );
    }

    public function testEncodesSlashSoItCannotChangeThePath(): void
    {
        self::assertSame('/api/v2/leads/..%2Fusers', Path::expand('/api/v2/leads/{id}', ['id' => '../users']));
    }

    public function testRejectsMissingValue(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Path::expand('/api/v2/leads/{id}');
    }

    public function testRejectsEmptyValue(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Path::expand('/api/v2/leads/{id}', ['id' => '']);
    }

    public function testRejectsUnusedValue(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Path::expand('/api/v2/leads', ['id' => 'abc']);
    }
}
