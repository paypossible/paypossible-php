<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * A payment estimate.
 */
final readonly class AsLowAsOutput
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['html'];

    /**
     * @param string $html HTML snippet showing the lowest estimated monthly payment.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $html,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            html: Hydrator::string($data, 'html', 'AsLowAsOutput'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
