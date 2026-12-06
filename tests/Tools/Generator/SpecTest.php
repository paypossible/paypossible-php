<?php

declare(strict_types=1);

namespace PayPossible\Tests\Tools\Generator;

use PayPossible\Tools\Generator\Json;
use PayPossible\Tools\Generator\Operation;
use PayPossible\Tools\Generator\Spec;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * How operations' responses are read, including shared responses
 * (`#/components/responses/…`) and the error codes they document.
 */
#[CoversClass(Spec::class)]
#[CoversClass(Operation::class)]
#[CoversClass(Json::class)]
final class SpecTest extends TestCase
{
    private const array THING = ['content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/Thing']]]];

    private const array NOT_FOUND = [
        'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ErrorResponse']]],
        'x-error-codes' => ['not_found'],
    ];

    private const array INVALID_INPUT = [
        'content' => ['application/json' => ['schema' => ['anyOf' => [
            ['$ref' => '#/components/schemas/ValidationErrors'],
            ['$ref' => '#/components/schemas/ErrorResponse'],
        ]]]],
        'x-error-codes' => ['parse_error'],
    ];

    public function testResolvesASharedSuccessResponse(): void
    {
        $operation = self::operation(['200' => ['$ref' => '#/components/responses/Thing']]);

        self::assertSame([200 => ['$ref' => '#/components/schemas/Thing']], $operation->responses);
    }

    public function testReadsErrorCodesThroughASharedResponse(): void
    {
        $operation = self::operation(['200' => self::THING, '404' => ['$ref' => '#/components/responses/NotFound']]);

        self::assertSame([404 => ['codes' => ['not_found'], 'fieldErrors' => false]], $operation->errors);
    }

    public function testFieldErrorsAreSeenInsideAnyOf(): void
    {
        $operation = self::operation(['200' => self::THING, '400' => self::INVALID_INPUT]);

        self::assertSame([400 => ['codes' => ['parse_error'], 'fieldErrors' => true]], $operation->errors);
    }

    public function testFieldErrorsAloneNeedNoCodes(): void
    {
        $operation = self::operation(['200' => self::THING, '400' => [
            'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/ValidationErrors']]],
        ]]);

        self::assertSame([400 => ['codes' => [], 'fieldErrors' => true]], $operation->errors);
    }

    public function testUnknownSharedResponseFails(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('getThing: unknown response "#/components/responses/Gone"');

        self::operation(['200' => self::THING, '410' => ['$ref' => '#/components/responses/Gone']]);
    }

    public function testNonLocalResponseReferenceFails(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('getThing: unknown response "errors.json#/NotFound"');

        self::operation(['200' => self::THING, '404' => ['$ref' => 'errors.json#/NotFound']]);
    }

    public function testUnknownErrorCodeFails(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('getThing 404: unknown error code "gone"');

        self::operation(['200' => self::THING, '404' => ['x-error-codes' => ['gone']] + self::NOT_FOUND]);
    }

    public function testErrorResponseThatDocumentsNothingFails(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('getThing 404: documents no error codes or field errors');

        self::operation(['200' => self::THING, '404' => ['description' => 'Not found']]);
    }

    /**
     * @param array<int, array<mixed>> $responses
     */
    private static function operation(array $responses): Operation
    {
        $spec = new Spec([
            'paths' => ['/things/{id}' => ['get' => [
                'operationId' => 'getThing',
                'tags' => ['things'],
                'parameters' => [['in' => 'path', 'name' => 'id']],
                'responses' => $responses,
            ]]],
            'components' => [
                'schemas' => [
                    'Thing' => ['type' => 'object', 'properties' => []],
                    'ErrorCode' => ['type' => 'string', 'enum' => ['not_found', 'parse_error']],
                    'ErrorResponse' => ['type' => 'object'],
                    'ValidationErrors' => ['type' => 'object'],
                ],
                'responses' => [
                    'Thing' => self::THING,
                    'NotFound' => self::NOT_FOUND,
                ],
            ],
            'webhooks' => [],
        ]);

        return $spec->operations()[0];
    }
}
