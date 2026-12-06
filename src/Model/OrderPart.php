<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * An installed part, recorded when the order shipped.
 */
final readonly class OrderPart
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['model', 'serial'];

    /**
     * @param string $model Model number.
     * @param string $serial Serial number.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $model,
        public string $serial,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            model: Hydrator::string($data, 'model', 'OrderPart'),
            serial: Hydrator::string($data, 'serial', 'OrderPart'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
