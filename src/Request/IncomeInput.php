<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use DateTimeInterface;
use JsonSerializable;
use PayPossible\Enum\IncomeType;
use PayPossible\Enum\PayrollFrequency;
use PayPossible\Enum\PayrollType;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;

/**
 * The applicant's income, in whole US dollars.
 */
final readonly class IncomeInput implements JsonSerializable
{
    /**
     * @param Money|int|string|null|Omit $annualIncome Gross annual income.
     * @param Money|int|string|null|Omit $netMonthlyIncome Net monthly income.
     * @param IncomeType|string|null|Omit $incomeType Main source of income.
     * @param PayrollFrequency|string|null|Omit $payrollFrequency How often they are paid.
     * @param PayrollType|string|null|Omit $payrollType How they are paid.
     * @param DateTimeInterface|string|null|Omit $lastPayDate Most recent payday; not in the future.
     * @param DateTimeInterface|string|null|Omit $nextPayDate Next payday: not in the past and after `last_pay_date`. At most 7 days ahead for weekly pay, 14 for biweekly and 31 for monthly. For twice-monthly pay, at most 28 days ahead and 10 to 16 days after `last_pay_date`.
     * @param int|null|Omit $monthlyHouseholdExpense Monthly household expenses.
     */
    public function __construct(
        public Money|int|string|Omit|null $annualIncome = Omit::Value,
        public Money|int|string|Omit|null $netMonthlyIncome = Omit::Value,
        public IncomeType|string|Omit|null $incomeType = Omit::Value,
        public PayrollFrequency|string|Omit|null $payrollFrequency = Omit::Value,
        public PayrollType|string|Omit|null $payrollType = Omit::Value,
        public DateTimeInterface|string|Omit|null $lastPayDate = Omit::Value,
        public DateTimeInterface|string|Omit|null $nextPayDate = Omit::Value,
        public int|Omit|null $monthlyHouseholdExpense = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'annual_income' => $this->annualIncome,
            'net_monthly_income' => $this->netMonthlyIncome,
            'income_type' => $this->incomeType,
            'payroll_frequency' => $this->payrollFrequency,
            'payroll_type' => $this->payrollType,
            'last_pay_date' => $this->lastPayDate instanceof DateTimeInterface ? $this->lastPayDate->format('Y-m-d') : $this->lastPayDate,
            'next_pay_date' => $this->nextPayDate instanceof DateTimeInterface ? $this->nextPayDate->format('Y-m-d') : $this->nextPayDate,
            'monthly_household_expense' => $this->monthlyHouseholdExpense,
        ];
    }
}
