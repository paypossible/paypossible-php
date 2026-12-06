<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * A valid phone number.
 */
final readonly class PhoneNumberOutput
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['number'];

    /**
     * @param string $number The number in E.164 format.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $number,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            number: Hydrator::string($data, 'number', 'PhoneNumberOutput'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
