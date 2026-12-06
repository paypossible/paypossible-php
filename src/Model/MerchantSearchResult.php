<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\LoanPurpose;
use PayPossible\Support\FieldRequirements;
use PayPossible\Support\Hydrator;

/**
 * A merchant's public profile and application requirements.
 */
final readonly class MerchantSearchResult
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'business',
        'name',
        'code',
        'address',
        'phone',
        'email',
        'loan_type',
        'selectable_loan_type',
        'selectable_product',
        'ping_fields',
        'apply_fields',
    ];

    /**
     * @param string $id Merchant identifier.
     * @param BusinessRef $business The merchant's business.
     * @param string $name Name.
     * @param string $code Public code.
     * @param ?ContactAddress $address Postal address.
     * @param ?ContactPhone $phone Phone number.
     * @param ?ContactEmail $email Email address.
     * @param LoanPurpose|string $loanType Default purpose of financing.
     * @param bool $selectableLoanType Whether applicants may choose the financing purpose.
     * @param bool $selectableProduct Whether applicants may choose a product.
     * @param FieldRequirements $pingFields The application fields the merchant's lenders need to pre-qualify an applicant: field name → `true` if required, or a nested object for grouped fields (e.g. `personal`). Empty if the merchant has no active lending programs.
     * @param FieldRequirements $applyFields The fields needed to apply for an offer, in the same form as `ping_fields`.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public BusinessRef $business,
        public string $name,
        public string $code,
        public ?ContactAddress $address,
        public ?ContactPhone $phone,
        public ?ContactEmail $email,
        public LoanPurpose|string $loanType,
        public bool $selectableLoanType,
        public bool $selectableProduct,
        public FieldRequirements $pingFields,
        public FieldRequirements $applyFields,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'MerchantSearchResult'),
            business: Hydrator::object($data, 'business', 'MerchantSearchResult', BusinessRef::fromArray(...)),
            name: Hydrator::string($data, 'name', 'MerchantSearchResult'),
            code: Hydrator::string($data, 'code', 'MerchantSearchResult'),
            address: Hydrator::nullableObject($data, 'address', 'MerchantSearchResult', ContactAddress::fromArray(...)),
            phone: Hydrator::nullableObject($data, 'phone', 'MerchantSearchResult', ContactPhone::fromArray(...)),
            email: Hydrator::nullableObject($data, 'email', 'MerchantSearchResult', ContactEmail::fromArray(...)),
            loanType: Hydrator::enum($data, 'loan_type', 'MerchantSearchResult', LoanPurpose::class),
            selectableLoanType: Hydrator::bool($data, 'selectable_loan_type', 'MerchantSearchResult'),
            selectableProduct: Hydrator::bool($data, 'selectable_product', 'MerchantSearchResult'),
            pingFields: Hydrator::object($data, 'ping_fields', 'MerchantSearchResult', FieldRequirements::fromArray(...)),
            applyFields: Hydrator::object($data, 'apply_fields', 'MerchantSearchResult', FieldRequirements::fromArray(...)),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
