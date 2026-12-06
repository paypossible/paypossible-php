<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\BankAccountType;
use PayPossible\Enum\PaymentMethod;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Redact;

/**
 * The applicant's bank account. Some callers only get the last 4
 * digits of the account number.
 */
final readonly class BankAccount
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'routing_number',
        'account_number',
        'account_type',
        'bank_name',
        'account_length',
        'payment_method',
        'debit_bin',
    ];

    /**
     * @param ?string $routingNumber ABA routing number.
     * @param ?string $accountNumber The account number: in full for the applicant, staff, superusers and admins of the merchant's business (and an anonymous caller in the createLead response); masked to its last 4 digits for other callers, e.g. "****6789".
     * @param BankAccountType|string|null $accountType Checking or savings.
     * @param ?string $bankName The bank's name.
     * @param ?int $accountLength Months the account has been open.
     * @param PaymentMethod|string|null $paymentMethod How they'd repay.
     * @param ?string $debitBin First digits of the debit card.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public ?string $routingNumber,
        public ?string $accountNumber,
        public BankAccountType|string|null $accountType,
        public ?string $bankName,
        public ?int $accountLength,
        public PaymentMethod|string|null $paymentMethod,
        public ?string $debitBin,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            routingNumber: Hydrator::nullableString($data, 'routing_number', 'BankAccount'),
            accountNumber: Hydrator::nullableString($data, 'account_number', 'BankAccount'),
            accountType: Hydrator::nullableEnum($data, 'account_type', 'BankAccount', BankAccountType::class),
            bankName: Hydrator::nullableString($data, 'bank_name', 'BankAccount'),
            accountLength: Hydrator::nullableInt($data, 'account_length', 'BankAccount'),
            paymentMethod: Hydrator::nullableEnum($data, 'payment_method', 'BankAccount', PaymentMethod::class),
            debitBin: Hydrator::nullableString($data, 'debit_bin', 'BankAccount'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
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
