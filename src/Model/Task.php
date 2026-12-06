<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\TaskState;
use PayPossible\Support\Hydrator;

/**
 * A background task an action started. Only its state is reported, never
 * its result: read the resource it worked on for the outcome.
 */
final readonly class Task
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'state', 'progress'];

    /**
     * @param string $id The task's id, as an action's `task_id` gave it.
     * @param TaskState|string $state Where the task is.
     * @param ?TaskProgress $progress How far a running task is, when it reports it; otherwise null.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public TaskState|string $state,
        public ?TaskProgress $progress,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Task'),
            state: Hydrator::enum($data, 'state', 'Task', TaskState::class),
            progress: Hydrator::nullableObject($data, 'progress', 'Task', TaskProgress::fromArray(...)),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
