<?php

declare(strict_types=1);

namespace PayPossible\Tests\Extension;

use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\Enum\TaskState;
use PayPossible\Exception\TaskTimeoutException;
use PayPossible\Extension\WaitsForTasks;
use PayPossible\PayPossible;
use PayPossible\Resource\Tasks;
use PayPossible\Tests\Fixtures\FakeClock;
use PayPossible\Tests\Fixtures\Http;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\TestCase;

#[CoversTrait(WaitsForTasks::class)]
#[CoversClass(TaskTimeoutException::class)]
#[CoversClass(Tasks::class)]
final class WaitsForTasksTest extends TestCase
{
    private MockClient $client;

    private FakeClock $clock;

    protected function setUp(): void
    {
        $this->client = Http::mockClient();
        $this->clock = new FakeClock();
    }

    public function testReturnsOnceTheTaskSucceeds(): void
    {
        $this->queue('queued', 'running', 'succeeded');

        $task = $this->tasks()->wait('t1');

        self::assertNotNull($task);
        self::assertSame(TaskState::Succeeded, $task->state);
        self::assertCount(3, $this->client->getRequests());
        self::assertSame([3.0, 3.0], $this->clock->sleeps);
    }

    public function testReturnsOnceTheTaskFails(): void
    {
        $this->queue('retrying', 'failed');

        self::assertSame(TaskState::Failed, $this->tasks()->wait('t1')?->state);
    }

    public function testNullTaskIdMeansNothingWasQueued(): void
    {
        self::assertNull($this->tasks()->wait(null));
        self::assertSame([], $this->client->getRequests());
    }

    public function testTimesOutWithTheLastKnownState(): void
    {
        $this->queue('queued', 'queued', 'running', 'running');

        try {
            $this->tasks()->wait('t1', timeout: 7.0, interval: 3.0);
            self::fail('Expected TaskTimeoutException.');
        } catch (TaskTimeoutException $e) {
            self::assertSame(TaskState::Running, $e->task->state);
            self::assertSame('Task t1 did not finish within 7 seconds (last state: running).', $e->getMessage());
            self::assertSame([3.0, 3.0], $this->clock->sleeps);
        }
    }

    public function testNeverPollsMoreThanOncePerSecond(): void
    {
        $this->queue('queued', 'succeeded');

        $this->tasks()->wait('t1', interval: 0.1);

        self::assertSame([1.0], $this->clock->sleeps);
    }

    public function testUnknownStateKeepsPolling(): void
    {
        $this->queue('paused_by_lender', 'succeeded');

        self::assertSame(TaskState::Succeeded, $this->tasks()->wait('t1')?->state);
        self::assertCount(2, $this->client->getRequests());
    }

    public function testPollsTheTaskEndpoint(): void
    {
        $this->queue('succeeded');

        $this->tasks()->wait('abc-123');

        self::assertSame('/api/v2/tasks/abc-123', $this->client->getRequests()[0]->getUri()->getPath());
    }

    private function queue(string ...$states): void
    {
        foreach ($states as $state) {
            $this->client->addResponse(Http::json(200, ['id' => 't1', 'state' => $state, 'progress' => null]));
        }
    }

    private function tasks(): Tasks
    {
        $factory = new Psr17Factory();

        return (new PayPossible(new TokenAuth('t'), new ClientOptions(Http::BASE_URI, $this->client, $factory, $factory, clock: $this->clock, sleeper: $this->clock)))->tasks;
    }
}
