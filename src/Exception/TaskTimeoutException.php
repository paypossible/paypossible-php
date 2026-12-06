<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use PayPossible\Model\Task;
use RuntimeException;

/**
 * A background task didn't finish within the time allowed. The work may
 * still finish later; $task is its last known state.
 */
final class TaskTimeoutException extends RuntimeException implements PayPossibleException
{
    public function __construct(
        public readonly Task $task,
        float $timeout,
    ) {
        parent::__construct(sprintf(
            'Task %s did not finish within %s seconds (last state: %s).',
            $task->id,
            rtrim(rtrim(number_format($timeout, 3, '.', ''), '0'), '.'),
            is_string($task->state) ? $task->state : $task->state->value,
        ));
    }
}
