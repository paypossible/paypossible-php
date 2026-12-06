<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * v1's formatted strings, for clients that show them as they are.
 */
final readonly class OfferDisplay
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'amount',
        'apr',
        'term',
        'payment',
        'monthly_payment',
        'fee_rate',
        'fee_fixed',
        'intro_apr',
        'intro_term',
        'intro_monthly_payment',
        'annual_fee',
        'downpayment',
        'max_amount_offered',
        'weekly_payment',
    ];

    /**
     * @param ?string $amount Amount or range, e.g. "$500–1,000".
     * @param ?string $apr APR or range, e.g. "9.99–29.99%".
     * @param ?string $term Term, e.g. "12 Months".
     * @param ?string $payment Payment and frequency, e.g. "$42.00 / Month".
     * @param ?string $monthlyPayment Monthly payment or range.
     * @param ?string $feeRate Origination fee rate or range.
     * @param ?string $feeFixed Fixed origination fee or range.
     * @param ?string $introApr Introductory APR, e.g. "0%".
     * @param ?string $introTerm Introductory term, e.g. "6 Months @ 0% APR".
     * @param ?string $introMonthlyPayment Introductory monthly payment.
     * @param ?string $annualFee Annual fee.
     * @param ?string $downpayment Down payment due at signing.
     * @param ?string $maxAmountOffered The lender's approval or spending limit, as text.
     * @param ?string $weeklyPayment Weekly payment.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public ?string $amount,
        public ?string $apr,
        public ?string $term,
        public ?string $payment,
        public ?string $monthlyPayment,
        public ?string $feeRate,
        public ?string $feeFixed,
        public ?string $introApr,
        public ?string $introTerm,
        public ?string $introMonthlyPayment,
        public ?string $annualFee,
        public ?string $downpayment,
        public ?string $maxAmountOffered,
        public ?string $weeklyPayment,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            amount: Hydrator::nullableString($data, 'amount', 'OfferDisplay'),
            apr: Hydrator::nullableString($data, 'apr', 'OfferDisplay'),
            term: Hydrator::nullableString($data, 'term', 'OfferDisplay'),
            payment: Hydrator::nullableString($data, 'payment', 'OfferDisplay'),
            monthlyPayment: Hydrator::nullableString($data, 'monthly_payment', 'OfferDisplay'),
            feeRate: Hydrator::nullableString($data, 'fee_rate', 'OfferDisplay'),
            feeFixed: Hydrator::nullableString($data, 'fee_fixed', 'OfferDisplay'),
            introApr: Hydrator::nullableString($data, 'intro_apr', 'OfferDisplay'),
            introTerm: Hydrator::nullableString($data, 'intro_term', 'OfferDisplay'),
            introMonthlyPayment: Hydrator::nullableString($data, 'intro_monthly_payment', 'OfferDisplay'),
            annualFee: Hydrator::nullableString($data, 'annual_fee', 'OfferDisplay'),
            downpayment: Hydrator::nullableString($data, 'downpayment', 'OfferDisplay'),
            maxAmountOffered: Hydrator::nullableString($data, 'max_amount_offered', 'OfferDisplay'),
            weeklyPayment: Hydrator::nullableString($data, 'weekly_payment', 'OfferDisplay'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
