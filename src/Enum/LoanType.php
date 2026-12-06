<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * The kind of financing.
 *
 * - `credit_line`: Credit Line
 * - `installment_loan`: Installment Loan
 * - `lease_to_own`: Lease-to-Own
 * - `personal_loan`: Personal Loan
 * - `retail_installment`: Retail Installment Contract
 */
enum LoanType: string
{
    /** Credit Line */
    case CreditLine = 'credit_line';

    /** Installment Loan */
    case InstallmentLoan = 'installment_loan';

    /** Lease-to-Own */
    case LeaseToOwn = 'lease_to_own';

    /** Personal Loan */
    case PersonalLoan = 'personal_loan';

    /** Retail Installment Contract */
    case RetailInstallment = 'retail_installment';
}
