<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;

/**
 * The applicant's mortgage, if any.
 */
final readonly class MortgageInput implements JsonSerializable
{
    /**
     * @param string|null|Omit $lenderName Mortgage lender.
     * @param Money|int|string|null|Omit $mortgagePayment Monthly rent or mortgage payment.
     * @param bool|null|Omit $hasFhaLoan Whether it's an FHA loan.
     * @param bool|null|Omit $currentWithLoan Whether payments are current.
     */
    public function __construct(
        public string|Omit|null $lenderName = Omit::Value,
        public Money|int|string|Omit|null $mortgagePayment = Omit::Value,
        public bool|Omit|null $hasFhaLoan = Omit::Value,
        public bool|Omit|null $currentWithLoan = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'lender_name' => $this->lenderName,
            'mortgage_payment' => $this->mortgagePayment,
            'has_fha_loan' => $this->hasFhaLoan,
            'current_with_loan' => $this->currentWithLoan,
        ];
    }
}
