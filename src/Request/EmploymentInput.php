<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use DateTimeInterface;
use JsonSerializable;
use PayPossible\Enum\EmploymentStatus;
use PayPossible\Enum\USState;
use PayPossible\Support\Omit;

/**
 * The applicant's employment.
 */
final readonly class EmploymentInput implements JsonSerializable
{
    /**
     * @param EmploymentStatus|string|null|Omit $status Employment status.
     * @param string|null|Omit $jobTitle Job title.
     * @param DateTimeInterface|string|null|Omit $hireDate When they started; not in the future.
     * @param string|null|Omit $employerName Employer.
     * @param string|null|Omit $employerStreet Employer's street address.
     * @param string|null|Omit $employerCity Employer's city.
     * @param USState|string|null|Omit $employerState Employer's state.
     * @param string|null|Omit $employerZip Employer's ZIP code: ##### or #####-####.
     * @param string|null|Omit $employerPhone Employer's phone number. Stored as E.164.
     */
    public function __construct(
        public EmploymentStatus|string|Omit|null $status = Omit::Value,
        public string|Omit|null $jobTitle = Omit::Value,
        public DateTimeInterface|string|Omit|null $hireDate = Omit::Value,
        public string|Omit|null $employerName = Omit::Value,
        public string|Omit|null $employerStreet = Omit::Value,
        public string|Omit|null $employerCity = Omit::Value,
        public USState|string|Omit|null $employerState = Omit::Value,
        public string|Omit|null $employerZip = Omit::Value,
        public string|Omit|null $employerPhone = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'status' => $this->status,
            'job_title' => $this->jobTitle,
            'hire_date' => $this->hireDate instanceof DateTimeInterface ? $this->hireDate->format('Y-m-d') : $this->hireDate,
            'employer_name' => $this->employerName,
            'employer_street' => $this->employerStreet,
            'employer_city' => $this->employerCity,
            'employer_state' => $this->employerState,
            'employer_zip' => $this->employerZip,
            'employer_phone' => $this->employerPhone,
        ];
    }
}
