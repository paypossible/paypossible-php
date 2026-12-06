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
 * Financing from a lender, with documents and available actions. With the background task this action queued.
 */
final readonly class LoanDetailWithTask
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
        'is_escrow',
        'items_requested',
        'stipulation_url',
        'contract_url',
        'actions',
        'task_id',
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
     * @param bool $isEscrow Whether funds are held in escrow.
     * @param ?string $itemsRequested What the borrower is buying.
     * @param ?string $stipulationUrl Where to provide documents the lender needs.
     * @param ?string $contractUrl The loan contract.
     * @param LoanActions $actions What the caller may do now.
     * @param ?string $taskId The background task this request queued, to follow with `getTask`; null when nothing was queued. When it has finished, read the resource for the outcome.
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
        public bool $isEscrow,
        public ?string $itemsRequested,
        public ?string $stipulationUrl,
        public ?string $contractUrl,
        public LoanActions $actions,
        public ?string $taskId,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'LoanDetailWithTask'),
            code: Hydrator::nullableString($data, 'code', 'LoanDetailWithTask'),
            leadId: Hydrator::nullableString($data, 'lead_id', 'LoanDetailWithTask'),
            merchantId: Hydrator::nullableString($data, 'merchant_id', 'LoanDetailWithTask'),
            productId: Hydrator::nullableString($data, 'product_id', 'LoanDetailWithTask'),
            parentId: Hydrator::nullableString($data, 'parent_id', 'LoanDetailWithTask'),
            customer: Hydrator::nullableObject($data, 'customer', 'LoanDetailWithTask', UserSummary::fromArray(...)),
            originator: Hydrator::nullableObject($data, 'originator', 'LoanDetailWithTask', Originator::fromArray(...)),
            type: Hydrator::enum($data, 'type', 'LoanDetailWithTask', LoanType::class),
            status: Hydrator::enum($data, 'status', 'LoanDetailWithTask', LoanStatus::class),
            referenceId: Hydrator::nullableString($data, 'reference_id', 'LoanDetailWithTask'),
            approvedAmount: Hydrator::nullableMoney($data, 'approved_amount', 'LoanDetailWithTask'),
            fundedAmount: Hydrator::nullableMoney($data, 'funded_amount', 'LoanDetailWithTask'),
            payment: Hydrator::nullableMoney($data, 'payment', 'LoanDetailWithTask'),
            paymentFrequency: Hydrator::nullableEnum($data, 'payment_frequency', 'LoanDetailWithTask', TermUnit::class),
            downpayment: Hydrator::nullableMoney($data, 'downpayment', 'LoanDetailWithTask'),
            apr: Hydrator::nullableString($data, 'apr', 'LoanDetailWithTask'),
            termLength: Hydrator::nullableInt($data, 'term_length', 'LoanDetailWithTask'),
            termUnit: Hydrator::nullableEnum($data, 'term_unit', 'LoanDetailWithTask', TermUnit::class),
            isLocked: Hydrator::bool($data, 'is_locked', 'LoanDetailWithTask'),
            isDelinquent: Hydrator::nullableBool($data, 'is_delinquent', 'LoanDetailWithTask'),
            bankName: Hydrator::nullableString($data, 'bank_name', 'LoanDetailWithTask'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'LoanDetailWithTask'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'LoanDetailWithTask'),
            dateApproved: Hydrator::nullableDateTime($data, 'date_approved', 'LoanDetailWithTask'),
            dateFunded: Hydrator::nullableDateTime($data, 'date_funded', 'LoanDetailWithTask'),
            isEscrow: Hydrator::bool($data, 'is_escrow', 'LoanDetailWithTask'),
            itemsRequested: Hydrator::nullableString($data, 'items_requested', 'LoanDetailWithTask'),
            stipulationUrl: Hydrator::nullableString($data, 'stipulation_url', 'LoanDetailWithTask'),
            contractUrl: Hydrator::nullableString($data, 'contract_url', 'LoanDetailWithTask'),
            actions: Hydrator::object($data, 'actions', 'LoanDetailWithTask', LoanActions::fromArray(...)),
            taskId: Hydrator::nullableString($data, 'task_id', 'LoanDetailWithTask'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
