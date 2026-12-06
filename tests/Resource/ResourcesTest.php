<?php

declare(strict_types=1);

namespace PayPossible\Tests\Resource;

use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use PayPossible\Auth\Anonymous;
use PayPossible\Auth\Credentials;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\Enum\LeadStatus;
use PayPossible\Model\OrderDetail;
use PayPossible\PayPossible;
use PayPossible\Query\ListLeadsQuery;
use PayPossible\Request\LeadCreate;
use PayPossible\Request\NewPersonalInput;
use PayPossible\Resource\Emails;
use PayPossible\Resource\Leads;
use PayPossible\Resource\Loans;
use PayPossible\Resource\Merchants;
use PayPossible\Resource\Offers;
use PayPossible\Resource\Orders;
use PayPossible\Resource\Users;
use PayPossible\Tests\Fixtures\Http;
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * Happy paths through generated resources, one per kind of response.
 */
#[CoversClass(Leads::class)]
#[CoversClass(Orders::class)]
#[CoversClass(Offers::class)]
#[CoversClass(Loans::class)]
#[CoversClass(Users::class)]
#[CoversClass(Emails::class)]
#[CoversClass(Merchants::class)]
#[CoversClass(PayPossible::class)]
final class ResourcesTest extends TestCase
{
    private MockClient $client;

    protected function setUp(): void
    {
        $this->client = Http::mockClient();
    }

    public function testCreatePostsBodyAndReturnsModel(): void
    {
        $this->client->addResponse(Http::json(201, SpecExamples::response('createLead', 201)));

        $lead = $this->paypossible()->leads->create(new LeadCreate(
            personal: new NewPersonalInput('Ann', 'Lee', 'ann@example.com'),
            merchantCode: 'ACME',
        ));

        self::assertSame(SpecExamples::response('createLead', 201)['id'], $lead->id);
        $request = $this->lastRequest();
        self::assertSame('POST', $request->getMethod());
        self::assertSame('/api/v2/leads', $request->getUri()->getPath());
        self::assertSame(
            '{"personal":{"first_name":"Ann","last_name":"Lee","email":"ann@example.com"},"merchant_code":"ACME"}',
            (string) $request->getBody(),
        );
    }

    public function testArrayBodyIsSentAsIs(): void
    {
        $this->client->addResponse(Http::json(201, SpecExamples::response('createLead', 201)));

        $this->paypossible()->leads->create(['merchant_code' => 'ACME', 'brand_new_field' => true]);

        self::assertSame('{"merchant_code":"ACME","brand_new_field":true}', (string) $this->lastRequest()->getBody());
    }

    public function testListSendsQueryAndPaginates(): void
    {
        $this->client->addResponse(Http::json(200, ['next' => null] + SpecExamples::response('listLeads', 200)));

        $leads = $this->paypossible()->leads->list(new ListLeadsQuery(status: [LeadStatus::Approved], count: true));

        self::assertSame('status=approved&count=true', $this->lastRequest()->getUri()->getQuery());
        self::assertCount(1, iterator_to_array($leads));
    }

    public function testListWithoutQuerySendsNoParameters(): void
    {
        $this->client->addResponse(Http::json(200, ['next' => null] + SpecExamples::response('listLeads', 200)));

        $this->paypossible()->leads->list();

        self::assertSame('', $this->lastRequest()->getUri()->getQuery());
    }

    public function testActionWithoutBodyReturnsObjectWithTask(): void
    {
        $this->client->addResponse(Http::json(202, SpecExamples::response('pingLead', 202)));

        $lead = $this->paypossible()->leads->ping('0f1e2d3c-4b5a-4968-8776-655443322110');

        self::assertNotNull($lead->taskId);
        self::assertSame('/api/v2/leads/0f1e2d3c-4b5a-4968-8776-655443322110/ping', $this->lastRequest()->getUri()->getPath());
        self::assertSame('', (string) $this->lastRequest()->getBody());
    }

    public function testOptionalBodyDefaultsToEmptyObject(): void
    {
        $this->client->addResponse(Http::json(202, SpecExamples::response('approveOrder', 202)));

        $this->paypossible()->orders->approve('3c2b1a0f-9e8d-4c7b-a6f5-e4d3c2b1a0f9');

        self::assertSame('{}', (string) $this->lastRequest()->getBody());
    }

    public function testNoContentReturnsVoid(): void
    {
        $this->client->addResponse(Http::raw(204));

        $this->paypossible()->orders->delete('3c2b1a0f-9e8d-4c7b-a6f5-e4d3c2b1a0f9');

        self::assertSame('DELETE', $this->lastRequest()->getMethod());
    }

    public function testEmptyAcceptedReturnsVoid(): void
    {
        $this->client->addResponse(Http::raw(202));

        $this->paypossible()->offers->sdkAuth('8a7b6c5d-4e3f-4a1b-9c8d-7e6f5a4b3c2d', ['data' => null, 'status' => 'ok']);

        self::assertSame('/api/v2/offers/8a7b6c5d-4e3f-4a1b-9c8d-7e6f5a4b3c2d/sdk-auth', $this->lastRequest()->getUri()->getPath());
    }

    public function testCreateOrderReportsWhetherItWasCreated(): void
    {
        $this->client->addResponse(Http::json(201, SpecExamples::response('createLoanOrder', 201)));
        $this->client->addResponse(Http::json(200, SpecExamples::response('createLoanOrder', 200)));

        $created = $this->paypossible()->loans->createOrder('8a7b6c5d-4e3f-4a1b-9c8d-7e6f5a4b3c2d');
        $existing = $this->paypossible()->loans->createOrder('8a7b6c5d-4e3f-4a1b-9c8d-7e6f5a4b3c2d');

        self::assertTrue($created->created);
        self::assertInstanceOf(OrderDetail::class, $created->value);
        self::assertFalse($existing->created);
    }

    public function testListResponseReturnsModels(): void
    {
        $this->client->addResponse(Http::json(200, [['name' => 'America/Chicago', 'label' => 'Central'], ['name' => 'UTC', 'label' => 'UTC']]));

        $timezones = $this->paypossible()->users->timezones();

        self::assertCount(2, $timezones);
        self::assertSame('America/Chicago', $timezones[0]->name);
    }

    public function testFreeFormResponseMayBeNull(): void
    {
        $this->client->addResponse(Http::json(200, null));
        $this->client->addResponse(Http::json(200, ['session' => 'abc']));

        self::assertNull($this->paypossible()->orders->sdkParams('3c2b1a0f-9e8d-4c7b-a6f5-e4d3c2b1a0f9'));
        self::assertSame(['session' => 'abc'], $this->paypossible()->orders->sdkParams('3c2b1a0f-9e8d-4c7b-a6f5-e4d3c2b1a0f9'));
    }

    public function testEmailPathParameterIsEncoded(): void
    {
        $this->client->addResponse(Http::json(200, SpecExamples::response('getEmail', 200)));

        $this->paypossible()->emails->get('a+b@example.com');

        self::assertSame('/api/v2/emails/a%2Bb%40example.com', $this->lastRequest()->getUri()->getPath());
    }

    public function testPublicSearchWorksAnonymously(): void
    {
        $this->client->addResponse(Http::json(200, SpecExamples::response('searchMerchant', 200)));

        $merchant = $this->paypossible(new Anonymous())->merchants->search('ACME');

        self::assertSame(SpecExamples::response('searchMerchant', 200)['code'], $merchant->code);
        self::assertFalse($this->lastRequest()->hasHeader('Authorization'));
    }

    private function paypossible(Credentials $credentials = new TokenAuth('test-token')): PayPossible
    {
        $factory = new Psr17Factory();

        return new PayPossible($credentials, new ClientOptions(Http::BASE_URI, $this->client, $factory, $factory));
    }

    private function lastRequest(): RequestInterface
    {
        $request = $this->client->getLastRequest();
        self::assertInstanceOf(RequestInterface::class, $request);

        return $request;
    }
}
