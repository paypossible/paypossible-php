<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Enum;

/**
 * Highest education completed.
 *
 * - `high_school`: High School Diploma
 * - `associate`: Associate's Degree
 * - `bachelors`: Bachelor's Degree
 * - `masters`: Master's Degree
 * - `other_grad_degree`: Other Grad Degree
 * - `other`: Other
 */
enum EducationLevel: string
{
    /** High School Diploma */
    case HighSchool = 'high_school';

    /** Associate's Degree */
    case Associate = 'associate';

    /** Bachelor's Degree */
    case Bachelors = 'bachelors';

    /** Master's Degree */
    case Masters = 'masters';

    /** Other Grad Degree */
    case OtherGradDegree = 'other_grad_degree';

    /** Other */
    case Other = 'other';
}
