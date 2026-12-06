<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Where a background task is.
 *
 * - `queued`: Waiting to run. Unknown and expired task ids also report this.
 * - `running`: Running; `progress` may say how far it is.
 * - `retrying`: Failed for now and will be tried again.
 * - `succeeded`: Finished. This doesn't say what happened: read the resource.
 * - `failed`: Stopped with an error, or was cancelled.
 */
enum TaskState: string
{
    /** Waiting to run. Unknown and expired task ids also report this. */
    case Queued = 'queued';

    /** Running; `progress` may say how far it is. */
    case Running = 'running';

    /** Failed for now and will be tried again. */
    case Retrying = 'retrying';

    /** Finished. This doesn't say what happened: read the resource. */
    case Succeeded = 'succeeded';

    /** Stopped with an error, or was cancelled. */
    case Failed = 'failed';
}
