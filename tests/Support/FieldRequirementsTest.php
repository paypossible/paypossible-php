<?php

declare(strict_types=1);

namespace PayPossible\Tests\Support;

use PayPossible\Support\FieldRequirements;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(FieldRequirements::class)]
final class FieldRequirementsTest extends TestCase
{
    /**
     * The merchant search example's `ping_fields`.
     */
    private static function pingFields(): FieldRequirements
    {
        return FieldRequirements::fromArray([
            'merchant' => true,
            'personal' => ['first_name' => true, 'last_name' => true, 'email' => true, 'phone' => true, 'dob' => true, 'ssn' => true],
            'address' => ['street1' => true, 'city' => true, 'state' => true, 'zip' => true],
            'income' => ['annual_income' => true],
        ]);
    }

    public function testRequiresTopLevelAndNestedFields(): void
    {
        self::assertTrue(self::pingFields()->requires('merchant'));
        self::assertTrue(self::pingFields()->requires('personal.ssn'));
        self::assertTrue(self::pingFields()->requires('income.annual_income'));
    }

    public function testDoesNotRequireFieldsNotListed(): void
    {
        self::assertFalse(self::pingFields()->requires('personal.middle_name'));
        self::assertFalse(self::pingFields()->requires('bank_account.routing_number'));
    }

    public function testAGroupIsNotItselfARequiredField(): void
    {
        self::assertFalse(self::pingFields()->requires('personal'));
    }

    public function testPathsListsEveryRequiredLeafInOrder(): void
    {
        self::assertSame([
            'merchant',
            'personal.first_name', 'personal.last_name', 'personal.email', 'personal.phone', 'personal.dob', 'personal.ssn',
            'address.street1', 'address.city', 'address.state', 'address.zip',
            'income.annual_income',
        ], self::pingFields()->paths());
    }

    public function testSection(): void
    {
        $personal = self::pingFields()->section('personal');

        self::assertTrue($personal->requires('ssn'));
        self::assertTrue(self::pingFields()->section('missing')->isEmpty());
        self::assertTrue(self::pingFields()->section('merchant')->isEmpty());
    }

    public function testFalseLeavesAreNotRequired(): void
    {
        $fields = FieldRequirements::fromArray(['personal' => ['ssn' => false, 'dob' => true]]);

        self::assertSame(['personal.dob'], $fields->paths());
    }

    public function testEmpty(): void
    {
        self::assertTrue(FieldRequirements::fromArray([])->isEmpty());
        self::assertFalse(self::pingFields()->isEmpty());
    }

    public function testToArrayReturnsTheOriginalMap(): void
    {
        self::assertSame(['income' => ['annual_income' => true]], FieldRequirements::fromArray(['income' => ['annual_income' => true]])->toArray());
    }
}
