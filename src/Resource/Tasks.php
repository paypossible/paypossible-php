<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Resource;

use PayPossible\Exception\AccountLockedException;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\NotFoundException;
use PayPossible\Exception\PayPossibleException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TokenBlacklistedException;
use PayPossible\Extension\WaitsForTasks;
use PayPossible\Http\Path;
use PayPossible\Http\Transport;
use PayPossible\Model\Task;

/**
 * The tasks operations of the PayPossible API.
 */
final class Tasks
{
    use WaitsForTasks;

    public function __construct(
        private readonly Transport $transport,
    ) {}

    /**
     * Get a background task's state.
     *
     * #### Who can call
     *
     * Any authenticated user with the task's id. Ids are random and only given in the response of the action that queued the task.
     *
     * #### Behaviour
     *
     * Reports whether background work an action queued (see "Background work" in the API description) is queued, running or finished, with its progress when it reports it. Never its result: once it has finished, read the resource it worked on, or use the lead's `callback_url`. Ids of unknown or expired tasks report `queued`.
     *
     * #### Side effects
     *
     * None.
     *
     * #### Idempotency
     *
     * Safe: read-only. Poll it every few seconds at most.
     *
     * `GET /api/v2/tasks/{id}` (getTask)
     *
     * @throws AuthenticationException `not_authenticated`, `authentication_failed`
     * @throws TokenBlacklistedException `token_blacklisted`
     * @throws AccountLockedException `account_locked`
     * @throws NotFoundException `not_found`
     * @throws ServerException `server_error`
     * @throws PayPossibleException any other failure, e.g. a network error
     */
    public function get(string $id): Task
    {
        return Task::fromArray($this->transport->request('GET', Path::expand('/api/v2/tasks/{id}', ['id' => $id]))->object());
    }
}
