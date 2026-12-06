<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\LoanPurpose;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * A product or service customers can finance.
 */
final readonly class Product
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'business_id',
        'merchant_id',
        'category_id',
        'code',
        'description',
        'purpose',
        'quantity',
        'price',
        'amount',
        'brand',
        'sku',
        'upc',
        'sort_order',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Product identifier.
     * @param string $businessId The business selling it.
     * @param ?string $merchantId The merchant selling it, if only one does.
     * @param ?string $categoryId Its category, if any.
     * @param ?string $code Code, unique within the business.
     * @param string $description What it is.
     * @param LoanPurpose|string $purpose Purpose of financing it.
     * @param int $quantity Units included.
     * @param Money $price Price per unit.
     * @param Money $amount `price` × `quantity`.
     * @param ?string $brand Brand.
     * @param ?string $sku Stock keeping unit.
     * @param ?string $upc Universal product code.
     * @param int $sortOrder Position in the business's catalog.
     * @param DateTimeImmutable $dateCreated When the product was added.
     * @param DateTimeImmutable $dateUpdated When the product last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $businessId,
        public ?string $merchantId,
        public ?string $categoryId,
        public ?string $code,
        public string $description,
        public LoanPurpose|string $purpose,
        public int $quantity,
        public Money $price,
        public Money $amount,
        public ?string $brand,
        public ?string $sku,
        public ?string $upc,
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
            id: Hydrator::string($data, 'id', 'Product'),
            businessId: Hydrator::string($data, 'business_id', 'Product'),
            merchantId: Hydrator::nullableString($data, 'merchant_id', 'Product'),
            categoryId: Hydrator::nullableString($data, 'category_id', 'Product'),
            code: Hydrator::nullableString($data, 'code', 'Product'),
            description: Hydrator::string($data, 'description', 'Product'),
            purpose: Hydrator::enum($data, 'purpose', 'Product', LoanPurpose::class),
            quantity: Hydrator::int($data, 'quantity', 'Product'),
            price: Hydrator::money($data, 'price', 'Product'),
            amount: Hydrator::money($data, 'amount', 'Product'),
            brand: Hydrator::nullableString($data, 'brand', 'Product'),
            sku: Hydrator::nullableString($data, 'sku', 'Product'),
            upc: Hydrator::nullableString($data, 'upc', 'Product'),
            sortOrder: Hydrator::int($data, 'sort_order', 'Product'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Product'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Product'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
