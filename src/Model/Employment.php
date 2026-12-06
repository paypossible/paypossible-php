<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\EmploymentStatus;
use PayPossible\Support\Hydrator;

/**
 * The applicant's employment.
 */
final readonly class Employment
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'status',
        'job_title',
        'hire_date',
        'employer_name',
        'employer_street',
        'employer_city',
        'employer_state',
        'employer_zip',
        'employer_phone',
    ];

    /**
     * @param EmploymentStatus|string|null $status Employment status.
     * @param ?string $jobTitle Job title.
     * @param ?DateTimeImmutable $hireDate When they started.
     * @param ?string $employerName Employer.
     * @param ?string $employerStreet Employer's street address.
     * @param ?string $employerCity Employer's city.
     * @param ?string $employerState Employer's state.
     * @param ?string $employerZip Employer's ZIP code.
     * @param ?string $employerPhone Employer's phone, E.164.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public EmploymentStatus|string|null $status,
        public ?string $jobTitle,
        public ?DateTimeImmutable $hireDate,
        public ?string $employerName,
        public ?string $employerStreet,
        public ?string $employerCity,
        public ?string $employerState,
        public ?string $employerZip,
        public ?string $employerPhone,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            status: Hydrator::nullableEnum($data, 'status', 'Employment', EmploymentStatus::class),
            jobTitle: Hydrator::nullableString($data, 'job_title', 'Employment'),
            hireDate: Hydrator::nullableDate($data, 'hire_date', 'Employment'),
            employerName: Hydrator::nullableString($data, 'employer_name', 'Employment'),
            employerStreet: Hydrator::nullableString($data, 'employer_street', 'Employment'),
            employerCity: Hydrator::nullableString($data, 'employer_city', 'Employment'),
            employerState: Hydrator::nullableString($data, 'employer_state', 'Employment'),
            employerZip: Hydrator::nullableString($data, 'employer_zip', 'Employment'),
            employerPhone: Hydrator::nullableString($data, 'employer_phone', 'Employment'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
