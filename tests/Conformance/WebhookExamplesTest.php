<?php

declare(strict_types=1);

namespace PayPossible\Tests\Conformance;

use PayPossible\Model\StatusWebhook;
use PayPossible\Tests\Fixtures\ModelInspector;
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;

/**
 * Every webhook body documented in the spec hydrates without unknown fields.
 */
#[CoversNothing]
final class WebhookExamplesTest extends TestCase
{
    /**
     * @param array<mixed> $body
     */
    #[DataProviderExternal(SpecExamples::class, 'webhookExamples')]
    public function testExampleHydrates(array $body): void
    {
        $webhook = StatusWebhook::fromArray($body);

        self::assertSame($body['id'] ?? null, $webhook->id);
        self::assertSame([], ModelInspector::problems($webhook));
    }
}
