<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Omit;

/**
 * Details for the application. Sections update the lead's, field by
 * field; which fields are required depends on the lender (`apply_fields`
 * in getOffer).
 */
final readonly class OfferApply implements JsonSerializable
{
    /**
     * @param PersonalInput|null|Omit $personal The applicant.
     * @param AddressInput|null|Omit $address Home address.
     * @param EmploymentInput|null|Omit $employment Employment.
     * @param IncomeInput|null|Omit $income Income.
     * @param MortgageInput|null|Omit $mortgage Mortgage.
     * @param BankAccountInput|null|Omit $bankAccount Bank account.
     * @param DebitCardInput|null|Omit $debitCard Card for repayments, when the lender asks for one.
     */
    public function __construct(
        public PersonalInput|Omit|null $personal = Omit::Value,
        public AddressInput|Omit|null $address = Omit::Value,
        public EmploymentInput|Omit|null $employment = Omit::Value,
        public IncomeInput|Omit|null $income = Omit::Value,
        public MortgageInput|Omit|null $mortgage = Omit::Value,
        public BankAccountInput|Omit|null $bankAccount = Omit::Value,
        public DebitCardInput|Omit|null $debitCard = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'personal' => $this->personal,
            'address' => $this->address,
            'employment' => $this->employment,
            'income' => $this->income,
            'mortgage' => $this->mortgage,
            'bank_account' => $this->bankAccount,
            'debit_card' => $this->debitCard,
        ];
    }
}
