<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\BankAccountType;
use PayPossible\Enum\PaymentMethod;
use PayPossible\Support\Omit;
use PayPossible\Support\Redact;

/**
 * The applicant's bank account.
 */
final readonly class BankAccountInput implements JsonSerializable
{
    /**
     * @param string|null|Omit $routingNumber ABA routing number: 9 digits with a valid checksum.
     * @param string|null|Omit $accountNumber Account number, 4-17 digits. Returned in full only to the applicant, staff and admins of the merchant's business; masked to its last 4 digits for other callers.
     * @param BankAccountType|string|null|Omit $accountType Checking or savings.
     * @param string|null|Omit $bankName The bank.
     * @param int|null|Omit $accountLength Months the account has been open.
     * @param PaymentMethod|string|null|Omit $paymentMethod How they'd prefer to repay.
     * @param string|null|Omit $debitBin First 6 or 8 digits of the debit card, starting with 3-6.
     */
    public function __construct(
        public string|Omit|null $routingNumber = Omit::Value,
        public string|Omit|null $accountNumber = Omit::Value,
        public BankAccountType|string|Omit|null $accountType = Omit::Value,
        public string|Omit|null $bankName = Omit::Value,
        public int|Omit|null $accountLength = Omit::Value,
        public PaymentMethod|string|Omit|null $paymentMethod = Omit::Value,
        public string|Omit|null $debitBin = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'routing_number' => $this->routingNumber,
            'account_number' => $this->accountNumber,
            'account_type' => $this->accountType,
            'bank_name' => $this->bankName,
            'account_length' => $this->accountLength,
            'payment_method' => $this->paymentMethod,
            'debit_bin' => $this->debitBin,
        ];
    }

    /**
     * Hides $accountNumber from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'accountNumber' => Redact::value($this->accountNumber),
        ]);
    }
}
