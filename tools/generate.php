<?php

declare(strict_types=1);

/*
 * Regenerates src/{Enum,Model,Request,Query,Resource} and src/PayPossible.php
 * from spec/openapi.json. Run it with `composer generate`, which also
 * formats the output.
 */

use PayPossible\Tools\Generator\Generator;
use PayPossible\Tools\Generator\Spec;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);

/** @var array<string, array{string, string}> $operationNames */
$operationNames = require __DIR__ . '/Generator/operations.php';

/** @var array<string, list<string>> $extensions */
$extensions = require __DIR__ . '/Generator/extensions.php';

$files = (new Generator(Spec::fromFile($root . '/spec/openapi.json'), $operationNames, $extensions))->generate();
Generator::write($root . '/src', $files);

$counts = [];
foreach (array_keys($files) as $path) {
    $group = dirname($path) === '.' ? 'Client' : dirname($path);
    $counts[$group] = ($counts[$group] ?? 0) + 1;
}
ksort($counts);

$summary = [];
foreach ($counts as $group => $count) {
    $summary[] = sprintf('%s %d', $group, $count);
}

echo sprintf("Generated %d files: %s\n", count($files), implode(', ', $summary));
