<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\IncomeType;
use PayPossible\Enum\PayrollFrequency;
use PayPossible\Enum\PayrollType;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * The applicant's income, in whole US dollars.
 */
final readonly class Income
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'annual_income',
        'net_monthly_income',
        'income_type',
        'payroll_frequency',
        'payroll_type',
        'last_pay_date',
        'next_pay_date',
        'monthly_household_expense',
    ];

    /**
     * @param ?Money $annualIncome Gross annual income.
     * @param ?Money $netMonthlyIncome Net monthly income.
     * @param IncomeType|string|null $incomeType Main source of income.
     * @param PayrollFrequency|string|null $payrollFrequency Pay frequency.
     * @param PayrollType|string|null $payrollType How they are paid.
     * @param ?DateTimeImmutable $lastPayDate Most recent payday.
     * @param ?DateTimeImmutable $nextPayDate Next payday.
     * @param ?int $monthlyHouseholdExpense Monthly household expenses.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public ?Money $annualIncome,
        public ?Money $netMonthlyIncome,
        public IncomeType|string|null $incomeType,
        public PayrollFrequency|string|null $payrollFrequency,
        public PayrollType|string|null $payrollType,
        public ?DateTimeImmutable $lastPayDate,
        public ?DateTimeImmutable $nextPayDate,
        public ?int $monthlyHouseholdExpense,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            annualIncome: Hydrator::nullableMoney($data, 'annual_income', 'Income'),
            netMonthlyIncome: Hydrator::nullableMoney($data, 'net_monthly_income', 'Income'),
            incomeType: Hydrator::nullableEnum($data, 'income_type', 'Income', IncomeType::class),
            payrollFrequency: Hydrator::nullableEnum($data, 'payroll_frequency', 'Income', PayrollFrequency::class),
            payrollType: Hydrator::nullableEnum($data, 'payroll_type', 'Income', PayrollType::class),
            lastPayDate: Hydrator::nullableDate($data, 'last_pay_date', 'Income'),
            nextPayDate: Hydrator::nullableDate($data, 'next_pay_date', 'Income'),
            monthlyHouseholdExpense: Hydrator::nullableInt($data, 'monthly_household_expense', 'Income'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
