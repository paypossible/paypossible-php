<?php

declare(strict_types=1);

/*
 * Lists the most recently updated leads, with a total count.
 *
 *   PAYPOSSIBLE_TOKEN=... php examples/02-list-leads.php
 */

namespace PayPossible\Examples;

use PayPossible\Enum\LeadsOrdering;
use PayPossible\Query\ListLeadsQuery;

require __DIR__ . '/bootstrap.php';

$leads = client()->leads->list(new ListLeadsQuery(
    pageSize: 5,
    ordering: LeadsOrdering::DateUpdatedDesc,
    count: true,
));

$page = $leads->firstPage();
printf("%s%d leads\n", $page->countCapped === true ? 'more than ' : '', $page->count ?? 0);

foreach ($page->results as $lead) {
    printf(
        "- %s  %-20s  %10s  updated %s\n",
        $lead->code ?? $lead->id,
        value($lead->status),
        $lead->amount === null ? '-' : '$' . $lead->amount,
        $lead->dateUpdated->format('Y-m-d H:i'),
    );
}

// Iterating $leads itself (foreach ($leads as $lead)) would follow the
// pages to the end of the list.
