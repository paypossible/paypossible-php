<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\LoanPurpose;
use PayPossible\Support\Hydrator;

/**
 * A merchant: a storefront of a business, where customers apply.
 */
final readonly class Merchant
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'business_id',
        'name',
        'code',
        'classification',
        'address',
        'phone',
        'email',
        'loan_type',
        'selectable_loan_type',
        'selectable_product',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Merchant identifier.
     * @param string $businessId The business the merchant belongs to.
     * @param string $name Name.
     * @param string $code Public code used in application links and widgets.
     * @param ?ClassificationRef $classification Industry classification.
     * @param ?ContactAddress $address Postal address.
     * @param ?ContactPhone $phone Phone number.
     * @param ?ContactEmail $email Email address.
     * @param LoanPurpose|string $loanType Default purpose of financing.
     * @param bool $selectableLoanType Whether applicants may choose the financing purpose.
     * @param bool $selectableProduct Whether applicants may choose a product.
     * @param DateTimeImmutable $dateCreated When the merchant was created.
     * @param DateTimeImmutable $dateUpdated When the merchant last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $businessId,
        public string $name,
        public string $code,
        public ?ClassificationRef $classification,
        public ?ContactAddress $address,
        public ?ContactPhone $phone,
        public ?ContactEmail $email,
        public LoanPurpose|string $loanType,
        public bool $selectableLoanType,
        public bool $selectableProduct,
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
            id: Hydrator::string($data, 'id', 'Merchant'),
            businessId: Hydrator::string($data, 'business_id', 'Merchant'),
            name: Hydrator::string($data, 'name', 'Merchant'),
            code: Hydrator::string($data, 'code', 'Merchant'),
            classification: Hydrator::nullableObject($data, 'classification', 'Merchant', ClassificationRef::fromArray(...)),
            address: Hydrator::nullableObject($data, 'address', 'Merchant', ContactAddress::fromArray(...)),
            phone: Hydrator::nullableObject($data, 'phone', 'Merchant', ContactPhone::fromArray(...)),
            email: Hydrator::nullableObject($data, 'email', 'Merchant', ContactEmail::fromArray(...)),
            loanType: Hydrator::enum($data, 'loan_type', 'Merchant', LoanPurpose::class),
            selectableLoanType: Hydrator::bool($data, 'selectable_loan_type', 'Merchant'),
            selectableProduct: Hydrator::bool($data, 'selectable_product', 'Merchant'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Merchant'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Merchant'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
