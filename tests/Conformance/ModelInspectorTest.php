<?php

declare(strict_types=1);

namespace PayPossible\Tests\Conformance;

use PayPossible\Model\Lead;
use PayPossible\Tests\Fixtures\ModelInspector;
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * The conformance suites pass only if the inspector can fail: these prove it
 * reports what it is meant to.
 */
#[CoversNothing]
final class ModelInspectorTest extends TestCase
{
    public function testCleanModelHasNoProblems(): void
    {
        self::assertSame([], ModelInspector::problems(Lead::fromArray(self::lead())));
    }

    public function testReportsUnknownFields(): void
    {
        $lead = Lead::fromArray(['surprise' => 1] + self::lead());

        self::assertSame(['$->extra has unknown fields: surprise'], ModelInspector::problems($lead));
    }

    public function testReportsUnknownEnumValues(): void
    {
        $lead = Lead::fromArray(['status' => 'mystery'] + self::lead());

        self::assertSame(['$->status holds "mystery", which its enum lacks'], ModelInspector::problems($lead));
    }

    public function testReportsProblemsInNestedObjectsAndLists(): void
    {
        $data = self::lead();
        self::assertIsArray($data['customer']);
        $data['customer']['nickname'] = 'annie';

        self::assertSame(
            ['$[0]->customer->extra has unknown fields: nickname'],
            ModelInspector::problems([Lead::fromArray($data)]),
        );
    }

    /**
     * @return array<mixed>
     */
    private static function lead(): array
    {
        $page = SpecExamples::response('listLeads', 200);
        self::assertIsArray($page['results']);
        self::assertIsArray($page['results'][0]);

        return $page['results'][0];
    }
}
