<?php

declare(strict_types=1);

use PayPossible\Extension\WaitsForTasks;

/*
 * Hand-written traits to mix into generated resource classes:
 * resource property => list of trait classes.
 *
 * Generated files are never edited by hand; behaviour beyond the API's
 * operations lives in src/Extension and is added here.
 */

return [
    'tasks' => [WaitsForTasks::class],
];
