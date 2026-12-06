<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * An industry classification, for business verification.
 */
final readonly class Classification
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'name', 'parent_id'];

    /**
     * @param string $id Classification identifier.
     * @param string $name "Category - Subcategory".
     * @param string $parentId The category's identifier.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $parentId,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Classification'),
            name: Hydrator::string($data, 'name', 'Classification'),
            parentId: Hydrator::string($data, 'parent_id', 'Classification'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
