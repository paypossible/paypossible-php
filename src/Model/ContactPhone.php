<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\PhoneNumberType;
use PayPossible\Support\Hydrator;

/**
 * A business or merchant's phone number.
 */
final readonly class ContactPhone
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'number', 'type'];

    /**
     * @param string $id Phone number identifier.
     * @param string $number The number in E.164 format.
     * @param PhoneNumberType|string|null $type The kind of line.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $number,
        public PhoneNumberType|string|null $type,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'ContactPhone'),
            number: Hydrator::string($data, 'number', 'ContactPhone'),
            type: Hydrator::nullableEnum($data, 'type', 'ContactPhone', PhoneNumberType::class),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
