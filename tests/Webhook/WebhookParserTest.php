<?php

declare(strict_types=1);

namespace PayPossible\Tests\Webhook;

use PayPossible\Enum\LeadStatus;
use PayPossible\Enum\LoanStatus;
use PayPossible\Enum\OrderStatus;
use PayPossible\Enum\WebhookType;
use PayPossible\Exception\InvalidWebhookException;
use PayPossible\Webhook\StatusChange;
use PayPossible\Webhook\WebhookParser;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(WebhookParser::class)]
#[CoversClass(StatusChange::class)]
#[CoversClass(InvalidWebhookException::class)]
final class WebhookParserTest extends TestCase
{
    public function testLeadWebhook(): void
    {
        $change = WebhookParser::parse('{"type": "lead", "id": "0f1e2d3c-4b5a-4968-8776-655443322110", "status": "approved"}');

        self::assertSame(WebhookType::Lead, $change->type);
        self::assertSame(LeadStatus::Approved, $change->status);
        self::assertSame('0f1e2d3c-4b5a-4968-8776-655443322110', $change->id);
        self::assertNull($change->referenceId);
        self::assertTrue($change->isLead());
        self::assertFalse($change->isOrder());
    }

    public function testLoanWebhook(): void
    {
        $change = WebhookParser::parse('{"type": "loan", "id": "8a7b6c5d-4e3f-4a1b-9c8d-7e6f5a4b3c2d", "status": "approved"}');

        self::assertSame(LoanStatus::Approved, $change->status);
        self::assertTrue($change->isLoan());
    }

    public function testOrderWebhookCarriesReference(): void
    {
        $change = WebhookParser::parse('{"type": "order", "id": "3c2b1a0f-9e8d-4c7b-a6f5-e4d3c2b1a0f9", "reference_id": "PO-1042", "status": "approved"}');

        self::assertSame(OrderStatus::Approved, $change->status);
        self::assertSame('PO-1042', $change->referenceId);
        self::assertTrue($change->isOrder());
    }

    public function testStatusIsTypedByTheObjectType(): void
    {
        // "paid" is an order status but not a lead status.
        self::assertSame(OrderStatus::Paid, WebhookParser::parse('{"type": "order", "id": "x", "status": "paid"}')->status);
        self::assertSame('paid', WebhookParser::parse('{"type": "lead", "id": "x", "status": "paid"}')->status);
    }

    public function testUnknownTypeAndStatusStayStrings(): void
    {
        $change = WebhookParser::parse('{"type": "cart", "id": "x", "status": "abandoned"}');

        self::assertSame('cart', $change->type);
        self::assertSame('abandoned', $change->status);
        self::assertFalse($change->isLead() || $change->isLoan() || $change->isOrder());
    }

    public function testKeepsThePayloadIncludingUnknownFields(): void
    {
        $change = WebhookParser::fromArray(['type' => 'lead', 'id' => 'x', 'status' => 'pending', 'merchant_id' => 'm1']);

        self::assertSame(['merchant_id' => 'm1'], $change->payload->extra);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidBodies(): iterable
    {
        yield 'not JSON' => ['type=lead'];
        yield 'a list' => ['["lead"]'];
        yield 'a string' => ['"lead"'];
        yield 'missing id' => ['{"type": "lead", "status": "approved"}'];
        yield 'id not a string' => ['{"type": "lead", "id": 5, "status": "approved"}'];
        yield 'missing status' => ['{"type": "lead", "id": "x"}'];
    }

    #[DataProvider('invalidBodies')]
    public function testRejectsInvalidBodies(string $body): void
    {
        $this->expectException(InvalidWebhookException::class);

        WebhookParser::parse($body);
    }
}
