<?php

declare(strict_types=1);

namespace PayPossible\Tests\Generated;

use DateTimeImmutable;
use PayPossible\Enum\CreditScore;
use PayPossible\Enum\LeadsOrdering;
use PayPossible\Enum\LeadStatus;
use PayPossible\Enum\TermUnit;
use PayPossible\Http\JsonEncoder;
use PayPossible\Http\QueryEncoder;
use PayPossible\Model\Lead;
use PayPossible\Model\LeadDetailWithTask;
use PayPossible\Model\StatusWebhook;
use PayPossible\Model\UserSummary;
use PayPossible\Query\ListLeadsQuery;
use PayPossible\Request\LeadCreate;
use PayPossible\Request\LeadUpdate;
use PayPossible\Request\NewPersonalInput;
use PayPossible\Request\SDKCallbackInput;
use PayPossible\Support\Money;
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * Smoke tests of the generated classes, against examples from the spec.
 */
#[CoversClass(Lead::class)]
#[CoversClass(LeadDetailWithTask::class)]
#[CoversClass(UserSummary::class)]
#[CoversClass(StatusWebhook::class)]
#[CoversClass(LeadCreate::class)]
#[CoversClass(LeadUpdate::class)]
#[CoversClass(NewPersonalInput::class)]
#[CoversClass(SDKCallbackInput::class)]
#[CoversClass(ListLeadsQuery::class)]
final class GeneratedCodeTest extends TestCase
{
    public function testLeadHydratesFromListExample(): void
    {
        $page = SpecExamples::response('listLeads', 200);
        self::assertIsArray($page['results']);
        self::assertIsArray($page['results'][0]);

        $lead = Lead::fromArray($page['results'][0]);

        self::assertSame('0f1e2d3c-4b5a-4968-8776-655443322110', $lead->id);
        self::assertSame(LeadStatus::Approved, $lead->status);
        self::assertSame(CreditScore::Good, $lead->creditScore);
        self::assertNull($lead->channel);
        self::assertTrue(Money::of('2500.00')->equals($lead->amount ?? Money::of(0)));
        self::assertInstanceOf(UserSummary::class, $lead->customer);
        self::assertSame('ann', $lead->customer->username);
        self::assertEquals(new DateTimeImmutable('2026-11-20T08:15:00+00:00'), $lead->dateCreated);
        self::assertSame([], $lead->extra);
    }

    public function testDetailWithTaskHasTaskId(): void
    {
        $lead = LeadDetailWithTask::fromArray(SpecExamples::response('pingLead', 202));

        self::assertSame(LeadStatus::Pending, $lead->status);
        self::assertNotNull($lead->taskId);
    }

    public function testUnknownFieldsAndEnumValuesAreKept(): void
    {
        $page = SpecExamples::response('listLeads', 200);
        self::assertIsArray($page['results']);
        self::assertIsArray($page['results'][0]);
        $data = ['status' => 'brand_new_status', 'new_field' => 42] + $page['results'][0];

        $lead = Lead::fromArray($data);

        self::assertSame('brand_new_status', $lead->status);
        self::assertSame(['new_field' => 42], $lead->extra);
    }

    public function testWebhookStatusIsAString(): void
    {
        $webhook = StatusWebhook::fromArray(['type' => 'order', 'id' => '3c2b1a0f-9e8d-4c7b-a6f5-e4d3c2b1a0f9', 'status' => 'approved', 'reference_id' => 'PO-1042']);

        self::assertSame('approved', $webhook->status);
        self::assertSame('PO-1042', $webhook->referenceId);
    }

    public function testUpdateSendsOnlyGivenFieldsAndExplicitNull(): void
    {
        self::assertSame(
            '{"amount":{"amount":"2500.00","currency":"USD"},"callback_url":null}',
            JsonEncoder::encode(new LeadUpdate(amount: Money::dollars(2500), callbackUrl: null)),
        );
    }

    public function testEmptyUpdateIsAnEmptyObject(): void
    {
        self::assertSame('{}', JsonEncoder::encode(new LeadUpdate()));
    }

    public function testCreateWithNestedApplicantAndDate(): void
    {
        $lead = new LeadCreate(
            personal: new NewPersonalInput('Ann', 'Lee', 'ann@example.com', dob: new DateTimeImmutable('1990-01-31 15:00:00')),
            merchantCode: 'ACME',
            amount: 2500,
            creditScore: CreditScore::Good,
            agree: true,
        );

        self::assertSame(
            '{"personal":{"first_name":"Ann","last_name":"Lee","email":"ann@example.com","dob":"1990-01-31"},"merchant_code":"ACME","amount":2500,"credit_score":"good","agree":true}',
            JsonEncoder::encode($lead),
        );
    }

    public function testRequiredNullableKeysAreAlwaysSent(): void
    {
        self::assertSame(
            '{"data":null,"status":null,"token":null}',
            JsonEncoder::encode(new SDKCallbackInput(data: null, status: null, token: null)),
        );
    }

    public function testListQueryEncodesFiltersOrderingAndCount(): void
    {
        $query = new ListLeadsQuery(
            status: [LeadStatus::Approved, 'sent'],
            dateCreatedGte: '2026-11-01',
            ordering: LeadsOrdering::DateUpdatedDesc,
            count: true,
        );

        self::assertSame(
            'status=approved&status=sent&date_created__gte=2026-11-01&ordering=-date_updated&count=true',
            QueryEncoder::encode($query->toArray()),
        );
    }

    public function testEnumCaseNamesForAwkwardValues(): void
    {
        self::assertSame('bi-week', TermUnit::BiWeek->value);
        self::assertSame('-date_updated', LeadsOrdering::DateUpdatedDesc->value);
        self::assertSame('date_updated', LeadsOrdering::DateUpdatedAsc->value);
    }
}
