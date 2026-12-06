<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\LoanType;
use PayPossible\Enum\OfferStatus;
use PayPossible\Enum\TermUnit;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * A lender's offer of financing.
 */
final readonly class Offer
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'lead_id',
        'loan_id',
        'order_id',
        'originator',
        'status',
        'loan_type',
        'min_amount',
        'max_amount',
        'min_apr',
        'max_apr',
        'min_fee_rate',
        'max_fee_rate',
        'min_fee_fixed',
        'max_fee_fixed',
        'min_monthly_payment',
        'max_monthly_payment',
        'min_total_payment',
        'max_total_payment',
        'payment',
        'payment_frequency',
        'weekly_payment',
        'downpayment',
        'annual_fee',
        'prepayment_fee',
        'max_amount_offered',
        'term_length',
        'term_unit',
        'intro_apr',
        'intro_term_length',
        'intro_term_unit',
        'intro_monthly_payment',
        'allow_prepayment',
        'same_as_cash',
        'pre_approved',
        'pre_qualified',
        'sponsored',
        'bank_name',
        'display',
        'date_created',
        'date_updated',
        'date_expires',
    ];

    /**
     * @param string $id Offer identifier.
     * @param ?string $leadId The lead it was made for, if any.
     * @param ?string $loanId The loan it became, if any.
     * @param ?string $orderId The order it was made for, if any.
     * @param Originator $originator The lender.
     * @param OfferStatus|string $status Where the offer is.
     * @param LoanType|string $loanType The kind of financing.
     * @param ?Money $minAmount Smallest amount offered (whole dollars).
     * @param ?Money $maxAmount This offer's largest amount (whole dollars).
     * @param ?string $minApr Lowest APR, percent.
     * @param ?string $maxApr Highest APR, percent.
     * @param ?string $minFeeRate Lowest origination fee rate, percent.
     * @param ?string $maxFeeRate Highest origination fee rate, percent.
     * @param ?Money $minFeeFixed Lowest fixed origination fee.
     * @param ?Money $maxFeeFixed Highest fixed origination fee.
     * @param ?Money $minMonthlyPayment Lowest monthly payment.
     * @param ?Money $maxMonthlyPayment Highest monthly payment.
     * @param ?Money $minTotalPayment Lowest total repaid.
     * @param ?Money $maxTotalPayment Highest total repaid.
     * @param ?Money $payment Payment, if not monthly.
     * @param TermUnit|string|null $paymentFrequency How often `payment` is due.
     * @param ?Money $weeklyPayment Weekly payment.
     * @param ?Money $downpayment Down payment due at signing.
     * @param ?Money $annualFee Annual fee.
     * @param ?Money $prepaymentFee Fee for repaying early.
     * @param ?Money $maxAmountOffered The lender's approval or spending limit, when it reports one separately from this offer's amount (`max_amount`); it can be higher. Null otherwise.
     * @param ?int $termLength Term, in `term_unit`s.
     * @param TermUnit|string|null $termUnit Unit of `term_length`.
     * @param ?string $introApr Introductory APR, percent.
     * @param ?int $introTermLength Introductory term length.
     * @param TermUnit|string|null $introTermUnit Unit of the introductory term.
     * @param ?Money $introMonthlyPayment Introductory monthly payment.
     * @param ?bool $allowPrepayment Whether early repayment is allowed.
     * @param ?bool $sameAsCash Whether it is same-as-cash.
     * @param ?bool $preApproved Whether the applicant is pre-approved.
     * @param ?bool $preQualified Whether the applicant is pre-qualified.
     * @param ?bool $sponsored Whether the offer is sponsored.
     * @param ?string $bankName The lending bank's name.
     * @param OfferDisplay $display v1's formatted strings.
     * @param DateTimeImmutable $dateCreated When the offer was made.
     * @param DateTimeImmutable $dateUpdated When it last changed.
     * @param ?DateTimeImmutable $dateExpires When it expires.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public ?string $leadId,
        public ?string $loanId,
        public ?string $orderId,
        public Originator $originator,
        public OfferStatus|string $status,
        public LoanType|string $loanType,
        public ?Money $minAmount,
        public ?Money $maxAmount,
        public ?string $minApr,
        public ?string $maxApr,
        public ?string $minFeeRate,
        public ?string $maxFeeRate,
        public ?Money $minFeeFixed,
        public ?Money $maxFeeFixed,
        public ?Money $minMonthlyPayment,
        public ?Money $maxMonthlyPayment,
        public ?Money $minTotalPayment,
        public ?Money $maxTotalPayment,
        public ?Money $payment,
        public TermUnit|string|null $paymentFrequency,
        public ?Money $weeklyPayment,
        public ?Money $downpayment,
        public ?Money $annualFee,
        public ?Money $prepaymentFee,
        public ?Money $maxAmountOffered,
        public ?int $termLength,
        public TermUnit|string|null $termUnit,
        public ?string $introApr,
        public ?int $introTermLength,
        public TermUnit|string|null $introTermUnit,
        public ?Money $introMonthlyPayment,
        public ?bool $allowPrepayment,
        public ?bool $sameAsCash,
        public ?bool $preApproved,
        public ?bool $preQualified,
        public ?bool $sponsored,
        public ?string $bankName,
        public OfferDisplay $display,
        public DateTimeImmutable $dateCreated,
        public DateTimeImmutable $dateUpdated,
        public ?DateTimeImmutable $dateExpires,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Offer'),
            leadId: Hydrator::nullableString($data, 'lead_id', 'Offer'),
            loanId: Hydrator::nullableString($data, 'loan_id', 'Offer'),
            orderId: Hydrator::nullableString($data, 'order_id', 'Offer'),
            originator: Hydrator::object($data, 'originator', 'Offer', Originator::fromArray(...)),
            status: Hydrator::enum($data, 'status', 'Offer', OfferStatus::class),
            loanType: Hydrator::enum($data, 'loan_type', 'Offer', LoanType::class),
            minAmount: Hydrator::nullableMoney($data, 'min_amount', 'Offer'),
            maxAmount: Hydrator::nullableMoney($data, 'max_amount', 'Offer'),
            minApr: Hydrator::nullableString($data, 'min_apr', 'Offer'),
            maxApr: Hydrator::nullableString($data, 'max_apr', 'Offer'),
            minFeeRate: Hydrator::nullableString($data, 'min_fee_rate', 'Offer'),
            maxFeeRate: Hydrator::nullableString($data, 'max_fee_rate', 'Offer'),
            minFeeFixed: Hydrator::nullableMoney($data, 'min_fee_fixed', 'Offer'),
            maxFeeFixed: Hydrator::nullableMoney($data, 'max_fee_fixed', 'Offer'),
            minMonthlyPayment: Hydrator::nullableMoney($data, 'min_monthly_payment', 'Offer'),
            maxMonthlyPayment: Hydrator::nullableMoney($data, 'max_monthly_payment', 'Offer'),
            minTotalPayment: Hydrator::nullableMoney($data, 'min_total_payment', 'Offer'),
            maxTotalPayment: Hydrator::nullableMoney($data, 'max_total_payment', 'Offer'),
            payment: Hydrator::nullableMoney($data, 'payment', 'Offer'),
            paymentFrequency: Hydrator::nullableEnum($data, 'payment_frequency', 'Offer', TermUnit::class),
            weeklyPayment: Hydrator::nullableMoney($data, 'weekly_payment', 'Offer'),
            downpayment: Hydrator::nullableMoney($data, 'downpayment', 'Offer'),
            annualFee: Hydrator::nullableMoney($data, 'annual_fee', 'Offer'),
            prepaymentFee: Hydrator::nullableMoney($data, 'prepayment_fee', 'Offer'),
            maxAmountOffered: Hydrator::nullableMoney($data, 'max_amount_offered', 'Offer'),
            termLength: Hydrator::nullableInt($data, 'term_length', 'Offer'),
            termUnit: Hydrator::nullableEnum($data, 'term_unit', 'Offer', TermUnit::class),
            introApr: Hydrator::nullableString($data, 'intro_apr', 'Offer'),
            introTermLength: Hydrator::nullableInt($data, 'intro_term_length', 'Offer'),
            introTermUnit: Hydrator::nullableEnum($data, 'intro_term_unit', 'Offer', TermUnit::class),
            introMonthlyPayment: Hydrator::nullableMoney($data, 'intro_monthly_payment', 'Offer'),
            allowPrepayment: Hydrator::nullableBool($data, 'allow_prepayment', 'Offer'),
            sameAsCash: Hydrator::nullableBool($data, 'same_as_cash', 'Offer'),
            preApproved: Hydrator::nullableBool($data, 'pre_approved', 'Offer'),
            preQualified: Hydrator::nullableBool($data, 'pre_qualified', 'Offer'),
            sponsored: Hydrator::nullableBool($data, 'sponsored', 'Offer'),
            bankName: Hydrator::nullableString($data, 'bank_name', 'Offer'),
            display: Hydrator::object($data, 'display', 'Offer', OfferDisplay::fromArray(...)),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Offer'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Offer'),
            dateExpires: Hydrator::nullableDateTime($data, 'date_expires', 'Offer'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
