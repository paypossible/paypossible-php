<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * An industry classification.
 */
final readonly class ClassificationRef
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'name'];

    /**
     * @param string $id Classification identifier.
     * @param string $name "Category - Subcategory".
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $name,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'ClassificationRef'),
            name: Hydrator::string($data, 'name', 'ClassificationRef'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
