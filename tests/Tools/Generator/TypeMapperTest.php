<?php

declare(strict_types=1);

namespace PayPossible\Tests\Tools\Generator;

use PayPossible\Tools\Generator\BaseType;
use PayPossible\Tools\Generator\Field;
use PayPossible\Tools\Generator\Json;
use PayPossible\Tools\Generator\Spec;
use PayPossible\Tools\Generator\TypeMapper;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

#[CoversClass(TypeMapper::class)]
#[CoversClass(BaseType::class)]
#[CoversClass(Field::class)]
#[CoversClass(Spec::class)]
#[CoversClass(Json::class)]
final class TypeMapperTest extends TestCase
{
    private const array NULL = ['type' => 'null'];

    private const array MONEY_INPUT = ['anyOf' => [
        ['type' => 'number'],
        ['type' => 'object', 'properties' => ['amount' => ['type' => 'string'], 'currency' => ['type' => 'string']], 'additionalProperties' => false],
        ['type' => 'string'],
    ]];

    private TypeMapper $mapper;

    protected function setUp(): void
    {
        $this->mapper = new TypeMapper(new Spec([
            'paths' => [
                '/things' => [
                    'post' => [
                        'operationId' => 'createThing',
                        'tags' => ['things'],
                        'requestBody' => ['content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ThingInput']]]],
                        'responses' => ['201' => ['content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/Thing']]]]],
                    ],
                ],
            ],
            'components' => ['schemas' => [
                'Money' => ['type' => 'object'],
                'Status' => ['type' => 'string', 'enum' => ['on', 'off']],
                'Thing' => ['type' => 'object', 'properties' => ['child' => ['$ref' => '#/components/schemas/Child']]],
                'Child' => ['type' => 'object', 'properties' => []],
                'ThingInput' => ['type' => 'object', 'properties' => ['child' => ['$ref' => '#/components/schemas/ChildInput']]],
                'ChildInput' => ['type' => 'object', 'properties' => []],
            ]],
            'webhooks' => [],
        ]));
    }

    public function testRequiredString(): void
    {
        $field = $this->mapper->modelField('Thing', 'reference_id', ['type' => 'string', 'description' => "Your\n  reference."], true);

        self::assertSame('referenceId', $field->name);
        self::assertSame('reference_id', $field->key);
        self::assertSame('string', $field->type);
        self::assertNull($field->docType);
        self::assertSame('Your reference.', $field->description);
        self::assertSame("Hydrator::string(\$data, 'reference_id', 'Thing')", $field->hydrate);
    }

    public function testNullableDatetimeInModel(): void
    {
        $field = $this->mapper->modelField('Thing', 'date_pinged', ['anyOf' => [['type' => 'string', 'format' => 'date-time'], self::NULL]], true);

        self::assertSame('?DateTimeImmutable', $field->type);
        self::assertSame("Hydrator::nullableDateTime(\$data, 'date_pinged', 'Thing')", $field->hydrate);
    }

    public function testOptionalModelFieldIsNullable(): void
    {
        $field = $this->mapper->modelField('Thing', 'reference_id', ['type' => 'string'], false);

        self::assertSame('?string', $field->type);
        self::assertStringStartsWith('Hydrator::nullableString(', $field->hydrate);
    }

    public function testEnumRefInModelAcceptsUnknownValues(): void
    {
        $field = $this->mapper->modelField('Thing', 'status', ['$ref' => '#/components/schemas/Status'], true);

        self::assertSame('PayPossible\Enum\Status|string', $field->type);
        self::assertSame("Hydrator::enum(\$data, 'status', 'Thing', Status::class)", $field->hydrate);
    }

    public function testMoneyRefInModel(): void
    {
        $field = $this->mapper->modelField('Thing', 'amount', ['anyOf' => [['$ref' => '#/components/schemas/Money'], self::NULL]], true);

        self::assertSame('?PayPossible\Support\Money', $field->type);
        self::assertSame("Hydrator::nullableMoney(\$data, 'amount', 'Thing')", $field->hydrate);
    }

    public function testListOfObjectsInModel(): void
    {
        $field = $this->mapper->modelField('Thing', 'children', ['type' => 'array', 'items' => ['$ref' => '#/components/schemas/Child']], true);

        self::assertSame('array', $field->type);
        self::assertSame('list<Child>', $field->docType);
        self::assertSame("Hydrator::objectList(\$data, 'children', 'Thing', Child::fromArray(...))", $field->hydrate);
    }

    public function testFreeFormObjectAndAnyValueInModel(): void
    {
        $map = $this->mapper->modelField('Thing', 'sdk_data', ['type' => 'object'], true);
        $any = $this->mapper->modelField('Thing', 'errors', ['anyOf' => [[], self::NULL]], true);

        self::assertSame('array<mixed>', $map->docType);
        self::assertSame('mixed', $any->type);
        self::assertSame("Hydrator::mixed(\$data, 'errors')", $any->hydrate);
    }

    public function testRequiredFieldMapsBecomeFieldRequirements(): void
    {
        $ping = $this->mapper->modelField('Thing', 'ping_fields', ['type' => 'object'], true);
        $apply = $this->mapper->modelField('Thing', 'apply_fields', ['type' => 'object'], true);

        self::assertSame('PayPossible\Support\FieldRequirements', $ping->type);
        self::assertSame("Hydrator::object(\$data, 'ping_fields', 'Thing', FieldRequirements::fromArray(...))", $ping->hydrate);
        self::assertSame('PayPossible\Support\FieldRequirements', $apply->type);
    }

    public function testRequiredFieldMapNamesOnlyApplyToResponses(): void
    {
        self::assertSame('array|PayPossible\Support\Omit', $this->mapper->requestField('ping_fields', ['type' => 'object'], false)->type);
    }

    public function testUnionOfEnumsInModelIsString(): void
    {
        $field = $this->mapper->modelField('Thing', 'status', ['anyOf' => [['$ref' => '#/components/schemas/Status'], ['$ref' => '#/components/schemas/Status']]], true);

        self::assertSame('string', $field->type);
    }

    public function testMoneyInputInModelIsRejected(): void
    {
        $this->expectException(RuntimeException::class);

        $this->mapper->modelField('Thing', 'amount', self::MONEY_INPUT, true);
    }

    public function testOptionalNullableRequestFieldDefaultsToOmit(): void
    {
        $field = $this->mapper->requestField('callback_url', ['anyOf' => [['type' => 'string'], self::NULL]], false);

        self::assertSame('string|null|PayPossible\Support\Omit', $field->type);
        self::assertSame('Omit::Value', $field->default);
        self::assertSame('$this->callbackUrl', $field->serialize);
    }

    public function testOptionalNonNullableRequestFieldCannotBeNull(): void
    {
        $field = $this->mapper->requestField('agree', ['type' => 'boolean', 'default' => false], false);

        self::assertSame('bool|PayPossible\Support\Omit', $field->type);
    }

    public function testRequiredNullableRequestFieldHasNoDefault(): void
    {
        $field = $this->mapper->requestField('token', ['anyOf' => [['type' => 'string'], self::NULL]], true);

        self::assertSame('?string', $field->type);
        self::assertNull($field->default);
    }

    public function testRequiredAnyValueRequestFieldIsMixed(): void
    {
        $field = $this->mapper->requestField('data', [], true);

        self::assertSame('mixed', $field->type);
        self::assertNull($field->default);
    }

    public function testMoneyInputInRequest(): void
    {
        $field = $this->mapper->requestField('amount', ['anyOf' => [self::MONEY_INPUT, self::NULL]], false);

        self::assertSame('PayPossible\Support\Money|int|string|null|PayPossible\Support\Omit', $field->type);
        self::assertContains('PayPossible\Support\Money', $field->uses);
    }

    public function testDateInRequestIsFormatted(): void
    {
        $field = $this->mapper->requestField('dob', ['anyOf' => [['type' => 'string', 'format' => 'date'], self::NULL]], false);

        self::assertSame('DateTimeInterface|string|null|PayPossible\Support\Omit', $field->type);
        self::assertSame("\$this->dob instanceof DateTimeInterface ? \$this->dob->format('Y-m-d') : \$this->dob", $field->serialize);
    }

    public function testAllOfRefWithDefaultInRequest(): void
    {
        $field = $this->mapper->requestField('status', ['allOf' => [['$ref' => '#/components/schemas/Status']], 'default' => 'on'], false);

        self::assertSame('PayPossible\Enum\Status|string|PayPossible\Support\Omit', $field->type);
    }

    public function testObjectRefInRequestUsesRequestClass(): void
    {
        $field = $this->mapper->requestField('child', ['$ref' => '#/components/schemas/ChildInput'], true);

        self::assertSame('PayPossible\Request\ChildInput', $field->type);
    }

    public function testInlineEnumIsRegistered(): void
    {
        $field = $this->mapper->requestField('language', ['type' => 'string', 'enum' => ['en', 'es']], false);

        self::assertSame('PayPossible\Enum\Language|string|PayPossible\Support\Omit', $field->type);
        self::assertSame(['en', 'es'], $this->mapper->inlineEnums()['Language']['values']);
    }

    public function testInlineEnumWithDifferentValuesIsRejected(): void
    {
        $this->mapper->requestField('language', ['type' => 'string', 'enum' => ['en', 'es']], false);

        $this->expectException(RuntimeException::class);

        $this->mapper->requestField('language', ['type' => 'string', 'enum' => ['en']], false);
    }

    public function testQueryListOfEnums(): void
    {
        $field = $this->mapper->queryField('listThings', [
            'name' => 'status',
            'in' => 'query',
            'description' => 'Only these.',
            'schema' => ['anyOf' => [['type' => 'array', 'items' => ['$ref' => '#/components/schemas/Status']], self::NULL]],
        ]);

        self::assertSame('?array', $field->type);
        self::assertSame('list<Status|string>|null', $field->docType);
        self::assertSame('null', $field->default);
        self::assertSame('Only these.', $field->description);
    }

    public function testQueryDatetimeRange(): void
    {
        $field = $this->mapper->queryField('listThings', [
            'name' => 'date_created__gte',
            'in' => 'query',
            'schema' => ['anyOf' => [['type' => 'string', 'format' => 'date-time'], self::NULL]],
        ]);

        self::assertSame('dateCreatedGte', $field->name);
        self::assertSame('DateTimeInterface|string|null', $field->type);
    }

    public function testQueryOrderingBecomesAnEnum(): void
    {
        $field = $this->mapper->queryField('listThings', [
            'name' => 'ordering',
            'in' => 'query',
            'schema' => ['anyOf' => [['type' => 'string', 'enum' => ['-date_created', 'date_created']], self::NULL]],
        ]);

        self::assertSame('?PayPossible\Enum\ThingsOrdering', $field->type);
        $enum = $this->mapper->inlineEnums()['ThingsOrdering'];
        self::assertSame(['-date_created', 'date_created'], $enum['values']);
        self::assertTrue($enum['ordering']);
    }

    public function testSingleValueOrderingFromConst(): void
    {
        $this->mapper->queryField('listThings', [
            'name' => 'ordering',
            'in' => 'query',
            'schema' => ['anyOf' => [['type' => 'string', 'const' => 'name'], self::NULL]],
        ]);

        self::assertSame(['name'], $this->mapper->inlineEnums()['ThingsOrdering']['values']);
    }

    public function testClassForPicksNamespaceBySchemaRole(): void
    {
        self::assertSame('PayPossible\Enum\Status', $this->mapper->classFor('Status'));
        self::assertSame('PayPossible\Model\Thing', $this->mapper->classFor('Thing'));
        self::assertSame('PayPossible\Request\ThingInput', $this->mapper->classFor('ThingInput'));
        self::assertSame('PayPossible\Support\Money', $this->mapper->classFor('Money'));
    }

    public function testUnsupportedTypeIsRejected(): void
    {
        $this->expectException(RuntimeException::class);

        $this->mapper->modelField('Thing', 'n', ['type' => 'number'], true);
    }
}
