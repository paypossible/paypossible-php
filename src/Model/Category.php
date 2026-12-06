<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Support\Hydrator;

/**
 * A group of products in a business's catalog.
 */
final readonly class Category
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'business_id',
        'name',
        'product_count',
        'sort_order',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Category identifier.
     * @param string $businessId The business the category belongs to.
     * @param string $name Name.
     * @param int $productCount Number of active products in it.
     * @param int $sortOrder Position in the business's catalog.
     * @param DateTimeImmutable $dateCreated When the category was added.
     * @param DateTimeImmutable $dateUpdated When the category last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $businessId,
        public string $name,
        public int $productCount,
        public int $sortOrder,
        public DateTimeImmutable $dateCreated,
        public DateTimeImmutable $dateUpdated,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Category'),
            businessId: Hydrator::string($data, 'business_id', 'Category'),
            name: Hydrator::string($data, 'name', 'Category'),
            productCount: Hydrator::int($data, 'product_count', 'Category'),
            sortOrder: Hydrator::int($data, 'sort_order', 'Category'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Category'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Category'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
