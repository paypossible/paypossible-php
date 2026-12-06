<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * What the caller may do with the lead now.
 */
final readonly class LeadActions
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['copy', 'ping', 'reapply', 'update', 'validate'];

    /**
     * @param bool $copy Start a new application from this one.
     * @param bool $ping Ask lenders for offers.
     * @param bool $reapply Apply again with updated details.
     * @param bool $update Change the application.
     * @param bool $validate Check the application is complete enough to ping.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public bool $copy,
        public bool $ping,
        public bool $reapply,
        public bool $update,
        public bool $validate,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            copy: Hydrator::bool($data, 'copy', 'LeadActions'),
            ping: Hydrator::bool($data, 'ping', 'LeadActions'),
            reapply: Hydrator::bool($data, 'reapply', 'LeadActions'),
            update: Hydrator::bool($data, 'update', 'LeadActions'),
            validate: Hydrator::bool($data, 'validate', 'LeadActions'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
