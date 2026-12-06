<?php

declare(strict_types=1);

namespace PayPossible\Tests\Exception;

use PayPossible\Enum\FieldErrorCode;
use PayPossible\Exception\FieldError;
use PayPossible\Exception\ValidationErrors;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ValidationErrors::class)]
#[CoversClass(FieldError::class)]
final class ValidationErrorsTest extends TestCase
{
    private const array REQUIRED = ['code' => 'required', 'message' => 'This field is required.'];

    /**
     * The example from the API's "Errors" documentation.
     */
    private static function documentedExample(): ValidationErrors
    {
        return new ValidationErrors([
            'personal' => ['ssn' => [self::REQUIRED]],
            'non_field_errors' => [['code' => 'need_one_of', 'message' => 'An email or phone is required.']],
        ]);
    }

    public function testNestedObjectErrorsUseDottedPaths(): void
    {
        $errors = self::documentedExample()->get('personal.ssn');

        self::assertCount(1, $errors);
        self::assertSame('required', $errors[0]->code);
        self::assertSame('This field is required.', $errors[0]->message);
    }

    public function testNonFieldErrors(): void
    {
        $errors = self::documentedExample()->nonField();

        self::assertCount(1, $errors);
        self::assertSame('need_one_of', $errors[0]->code);
    }

    public function testPathsListEveryFieldWithErrorsInOrder(): void
    {
        self::assertSame(['personal.ssn', 'non_field_errors'], self::documentedExample()->paths());
    }

    public function testListItemErrorsAreIndexedAndCleanItemsSkipped(): void
    {
        $errors = new ValidationErrors([
            'items' => [
                [],
                ['price' => [['code' => 'min_value', 'message' => 'Ensure this value is greater than 0.']]],
            ],
        ]);

        self::assertSame(['items.1.price'], $errors->paths());
        self::assertSame('min_value', $errors->get('items.1.price')[0]->code);
    }

    public function testListsNestInsideListItems(): void
    {
        $errors = new ValidationErrors([
            'items' => [
                [],
                ['parts' => [[], ['sku' => [self::REQUIRED]]]],
            ],
        ]);

        self::assertSame(['items.1.parts.1.sku'], $errors->paths());
    }

    public function testErrorsAboutAWholeObjectStayOnItsPath(): void
    {
        $errors = new ValidationErrors(['personal' => [self::REQUIRED]]);

        self::assertSame('required', $errors->get('personal')[0]->code);
    }

    public function testAFieldNamedCodeIsNotMistakenForAnError(): void
    {
        $errors = new ValidationErrors(['code' => [['code' => 'otp_length', 'message' => 'Enter the 6-digit code.']]]);

        self::assertSame(['code'], $errors->paths());
        self::assertSame('otp_length', $errors->get('code')[0]->code);
    }

    public function testNestedNonFieldErrorsKeepTheirPath(): void
    {
        $errors = new ValidationErrors(['income' => ['non_field_errors' => [self::REQUIRED]]]);

        self::assertTrue($errors->has('income.non_field_errors'));
        self::assertSame([], $errors->nonField());
    }

    public function testMissingPathHasNoErrors(): void
    {
        $errors = self::documentedExample();

        self::assertFalse($errors->has('personal.email'));
        self::assertSame([], $errors->get('personal.email'));
    }

    public function testFirstReturnsTheFirstError(): void
    {
        self::assertSame('required', self::documentedExample()->first()?->code);
    }

    public function testCountIsTheNumberOfPaths(): void
    {
        self::assertCount(2, self::documentedExample());
    }

    public function testIteratesByPath(): void
    {
        $seen = [];
        foreach (self::documentedExample() as $path => $errors) {
            $seen[$path] = count($errors);
        }

        self::assertSame(['personal.ssn' => 1, 'non_field_errors' => 1], $seen);
    }

    public function testAllReturnsTheMap(): void
    {
        self::assertSame(['personal.ssn', 'non_field_errors'], array_keys(self::documentedExample()->all()));
    }

    public function testHasCodeAnywhereOrAtAPath(): void
    {
        $errors = self::documentedExample();

        self::assertTrue($errors->hasCode(FieldErrorCode::NeedOneOf));
        self::assertTrue($errors->hasCode('required', 'personal.ssn'));
        self::assertFalse($errors->hasCode(FieldErrorCode::Required, 'non_field_errors'));
        self::assertFalse($errors->hasCode(FieldErrorCode::PoBox));
        self::assertFalse((new ValidationErrors([]))->hasCode(FieldErrorCode::Required));
    }

    public function testFieldErrorIsMatchesEnumOrString(): void
    {
        $error = new FieldError('po_box', 'The address may not be a P.O. box.');

        self::assertTrue($error->is(FieldErrorCode::PoBox));
        self::assertTrue($error->is('required', 'po_box'));
        self::assertFalse($error->is(FieldErrorCode::Required));
        self::assertSame(FieldErrorCode::PoBox, $error->knownCode());
    }

    public function testUnknownFieldErrorCodeIsTreatedAsInvalid(): void
    {
        $error = new FieldError('brand_new_rule', 'Something new.');

        self::assertSame(FieldErrorCode::Invalid, $error->knownCode());
        self::assertSame('brand_new_rule', $error->code);
    }

    public function testNonArrayBodyGivesNoErrors(): void
    {
        $errors = new ValidationErrors('oops');

        self::assertTrue($errors->isEmpty());
        self::assertNull($errors->first());
    }

    public function testMalformedEntriesAreIgnored(): void
    {
        $errors = new ValidationErrors(['amount' => ['not an error', ['code' => 1, 'message' => 'x']], 'agree' => 'nope']);

        self::assertTrue($errors->isEmpty());
    }
}
