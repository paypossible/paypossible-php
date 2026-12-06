<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * What financing is for.
 *
 * - `auto`: Auto
 * - `baby`: Baby
 * - `boat`: Boat
 * - `business`: Business
 * - `debt_consolidation`: Debt Consolidation
 * - `green`: Green Loan
 * - `home_improvement`: Home Improvement
 * - `household_expenses`: Household Expenses
 * - `large_purchases`: Large Purchase
 * - `medical_dental`: Medical / Dental
 * - `moving_relocation`: Moving / Relocation
 * - `student_loan`: Student Loan
 * - `taxes`: Taxes
 * - `vacation`: Vacation
 * - `wedding`: Wedding/ Special Occasion
 * - `other`: Other
 */
enum LoanPurpose: string
{
    /** Auto */
    case Auto = 'auto';

    /** Baby */
    case Baby = 'baby';

    /** Boat */
    case Boat = 'boat';

    /** Business */
    case Business = 'business';

    /** Debt Consolidation */
    case DebtConsolidation = 'debt_consolidation';

    /** Green Loan */
    case Green = 'green';

    /** Home Improvement */
    case HomeImprovement = 'home_improvement';

    /** Household Expenses */
    case HouseholdExpenses = 'household_expenses';

    /** Large Purchase */
    case LargePurchases = 'large_purchases';

    /** Medical / Dental */
    case MedicalDental = 'medical_dental';

    /** Moving / Relocation */
    case MovingRelocation = 'moving_relocation';

    /** Student Loan */
    case StudentLoan = 'student_loan';

    /** Taxes */
    case Taxes = 'taxes';

    /** Vacation */
    case Vacation = 'vacation';

    /** Wedding/ Special Occasion */
    case Wedding = 'wedding';

    /** Other */
    case Other = 'other';
}
