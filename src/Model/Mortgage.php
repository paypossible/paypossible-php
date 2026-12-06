<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * The applicant's mortgage, if any.
 */
final readonly class Mortgage
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['lender_name', 'mortgage_payment', 'has_fha_loan', 'current_with_loan'];

    /**
     * @param ?string $lenderName Mortgage lender.
     * @param ?Money $mortgagePayment Monthly rent or mortgage payment.
     * @param ?bool $hasFhaLoan Whether it is an FHA loan.
     * @param ?bool $currentWithLoan Whether payments are current.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public ?string $lenderName,
        public ?Money $mortgagePayment,
        public ?bool $hasFhaLoan,
        public ?bool $currentWithLoan,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            lenderName: Hydrator::nullableString($data, 'lender_name', 'Mortgage'),
            mortgagePayment: Hydrator::nullableMoney($data, 'mortgage_payment', 'Mortgage'),
            hasFhaLoan: Hydrator::nullableBool($data, 'has_fha_loan', 'Mortgage'),
            currentWithLoan: Hydrator::nullableBool($data, 'current_with_loan', 'Mortgage'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
