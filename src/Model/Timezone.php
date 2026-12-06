<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * A time zone users can choose.
 */
final readonly class Timezone
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['name', 'label'];

    /**
     * @param string $name IANA name, the value to send.
     * @param string $label Display name.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $name,
        public string $label,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Hydrator::string($data, 'name', 'Timezone'),
            label: Hydrator::string($data, 'label', 'Timezone'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
