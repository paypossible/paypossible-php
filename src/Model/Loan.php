<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\LoanStatus;
use PayPossible\Enum\LoanType;
use PayPossible\Enum\TermUnit;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * Financing from a lender, from application through funding.
 */
final readonly class Loan
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'code',
        'lead_id',
        'merchant_id',
        'product_id',
        'parent_id',
        'customer',
        'originator',
        'type',
        'status',
        'reference_id',
        'approved_amount',
        'funded_amount',
        'payment',
        'payment_frequency',
        'downpayment',
        'apr',
        'term_length',
        'term_unit',
        'is_locked',
        'is_delinquent',
        'bank_name',
        'date_created',
        'date_updated',
        'date_approved',
        'date_funded',
    ];

    /**
     * @param string $id Loan identifier.
     * @param ?string $code The lead's short reference code.
     * @param ?string $leadId The lead it came from.
     * @param ?string $merchantId The merchant.
     * @param ?string $productId The product financed, if any.
     * @param ?string $parentId The loan this is part of, if any.
     * @param ?UserSummary $customer The borrower's account.
     * @param ?Originator $originator The lender.
     * @param LoanType|string $type The kind of financing.
     * @param LoanStatus|string $status Where the loan is.
     * @param ?string $referenceId The lender's reference.
     * @param ?Money $approvedAmount Amount approved.
     * @param ?Money $fundedAmount Amount funded.
     * @param ?Money $payment Regular payment.
     * @param TermUnit|string|null $paymentFrequency How often `payment` is due.
     * @param ?Money $downpayment Down payment.
     * @param ?string $apr APR, percent.
     * @param ?int $termLength Term, in `term_unit`s.
     * @param TermUnit|string|null $termUnit Unit of `term_length`.
     * @param bool $isLocked Whether the lender has locked the loan.
     * @param ?bool $isDelinquent Whether payments are behind.
     * @param ?string $bankName The lending bank's name.
     * @param DateTimeImmutable $dateCreated When the loan was created.
     * @param DateTimeImmutable $dateUpdated When it last changed.
     * @param ?DateTimeImmutable $dateApproved When it was approved.
     * @param ?DateTimeImmutable $dateFunded When it was funded.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public ?string $code,
        public ?string $leadId,
        public ?string $merchantId,
        public ?string $productId,
        public ?string $parentId,
        public ?UserSummary $customer,
        public ?Originator $originator,
        public LoanType|string $type,
        public LoanStatus|string $status,
        public ?string $referenceId,
        public ?Money $approvedAmount,
        public ?Money $fundedAmount,
        public ?Money $payment,
        public TermUnit|string|null $paymentFrequency,
        public ?Money $downpayment,
        public ?string $apr,
        public ?int $termLength,
        public TermUnit|string|null $termUnit,
        public bool $isLocked,
        public ?bool $isDelinquent,
        public ?string $bankName,
        public DateTimeImmutable $dateCreated,
        public DateTimeImmutable $dateUpdated,
        public ?DateTimeImmutable $dateApproved,
        public ?DateTimeImmutable $dateFunded,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Loan'),
            code: Hydrator::nullableString($data, 'code', 'Loan'),
            leadId: Hydrator::nullableString($data, 'lead_id', 'Loan'),
            merchantId: Hydrator::nullableString($data, 'merchant_id', 'Loan'),
            productId: Hydrator::nullableString($data, 'product_id', 'Loan'),
            parentId: Hydrator::nullableString($data, 'parent_id', 'Loan'),
            customer: Hydrator::nullableObject($data, 'customer', 'Loan', UserSummary::fromArray(...)),
            originator: Hydrator::nullableObject($data, 'originator', 'Loan', Originator::fromArray(...)),
            type: Hydrator::enum($data, 'type', 'Loan', LoanType::class),
            status: Hydrator::enum($data, 'status', 'Loan', LoanStatus::class),
            referenceId: Hydrator::nullableString($data, 'reference_id', 'Loan'),
            approvedAmount: Hydrator::nullableMoney($data, 'approved_amount', 'Loan'),
            fundedAmount: Hydrator::nullableMoney($data, 'funded_amount', 'Loan'),
            payment: Hydrator::nullableMoney($data, 'payment', 'Loan'),
            paymentFrequency: Hydrator::nullableEnum($data, 'payment_frequency', 'Loan', TermUnit::class),
            downpayment: Hydrator::nullableMoney($data, 'downpayment', 'Loan'),
            apr: Hydrator::nullableString($data, 'apr', 'Loan'),
            termLength: Hydrator::nullableInt($data, 'term_length', 'Loan'),
            termUnit: Hydrator::nullableEnum($data, 'term_unit', 'Loan', TermUnit::class),
            isLocked: Hydrator::bool($data, 'is_locked', 'Loan'),
            isDelinquent: Hydrator::nullableBool($data, 'is_delinquent', 'Loan'),
            bankName: Hydrator::nullableString($data, 'bank_name', 'Loan'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Loan'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Loan'),
            dateApproved: Hydrator::nullableDateTime($data, 'date_approved', 'Loan'),
            dateFunded: Hydrator::nullableDateTime($data, 'date_funded', 'Loan'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
