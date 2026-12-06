<?php

declare(strict_types=1);

namespace PayPossible\Extension;

use PayPossible\Enum\TaskState;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\TaskTimeoutException;
use PayPossible\Model\Task;

/**
 * Adds wait() to the generated Tasks resource, which supplies get() and
 * the transport (for its clock and sleeper).
 */
trait WaitsForTasks
{
    /** The API asks clients to poll every few seconds at most. */
    public const float MIN_POLL_INTERVAL = 1.0;

    abstract public function get(string $id): Task;

    /**
     * Waits for background work an action queued (its `task_id`) to finish,
     * polling getTask.
     *
     *     $lead = $paypossible->leads->ping($id);
     *     $paypossible->tasks->wait($lead->taskId);
     *     $lead = $paypossible->leads->get($id);    // read the outcome
     *
     * A finished task only says the work is done, not how it went: read the
     * resource it worked on for the outcome. An unknown or expired task id is
     * reported as queued, so it waits until the timeout.
     *
     * @param ?string $taskId   the action's `task_id`; null (nothing was queued) returns null at once
     * @param float   $timeout  seconds to wait in all
     * @param float   $interval seconds between polls; at least 1
     *
     * @return ?Task the task once it has succeeded or failed
     *
     * @throws TaskTimeoutException when it is still unfinished after $timeout seconds
     * @throws PayPossibleException when polling fails
     */
    public function wait(?string $taskId, float $timeout = 60.0, float $interval = 3.0): ?Task
    {
        if ($taskId === null) {
            return null;
        }

        $clock = $this->transport->clock();
        $sleeper = $this->transport->sleeper();
        $interval = max($interval, self::MIN_POLL_INTERVAL);
        $deadline = (float) $clock->now()->format('U.u') + $timeout;

        while (true) {
            $task = $this->get($taskId);
            if ($task->state === TaskState::Succeeded || $task->state === TaskState::Failed) {
                return $task;
            }

            if ((float) $clock->now()->format('U.u') + $interval > $deadline) {
                throw new TaskTimeoutException($task, $timeout);
            }

            $sleeper->sleep($interval);
        }
    }
}
