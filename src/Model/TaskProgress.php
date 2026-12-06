<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * How far a running task is, in its own steps.
 */
final readonly class TaskProgress
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['current', 'total'];

    /**
     * @param int $current Steps done.
     * @param int $total Steps in all.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public int $current,
        public int $total,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            current: Hydrator::int($data, 'current', 'TaskProgress'),
            total: Hydrator::int($data, 'total', 'TaskProgress'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
