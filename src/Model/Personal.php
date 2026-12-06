<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\EducationLevel;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Redact;

/**
 * The applicant. `ssn` is only given to some callers; `has_ssn` says
 * whether one was given.
 */
final readonly class Personal
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'dob',
        'ssn',
        'has_ssn',
        'driver_license',
        'license_state',
        'active_military',
        'military_veteran',
        'education_level',
    ];

    /**
     * @param ?string $firstName Given name.
     * @param ?string $lastName Family name.
     * @param ?string $email Email address.
     * @param ?string $phone Phone number, E.164.
     * @param ?DateTimeImmutable $dob Date of birth.
     * @param ?string $ssn Social Security number, 9 digits. Only for the applicant, staff, superusers and admins of the merchant's business (and an anonymous caller in the createLead response); null for other callers, who can use `has_ssn`.
     * @param bool $hasSsn Whether a Social Security number was given.
     * @param ?string $driverLicense Driver's license number.
     * @param ?string $licenseState State that issued the license.
     * @param ?bool $activeMilitary Serving in the military.
     * @param ?bool $militaryVeteran A military veteran.
     * @param EducationLevel|string|null $educationLevel Highest education.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $phone,
        public ?DateTimeImmutable $dob,
        public ?string $ssn,
        public bool $hasSsn,
        public ?string $driverLicense,
        public ?string $licenseState,
        public ?bool $activeMilitary,
        public ?bool $militaryVeteran,
        public EducationLevel|string|null $educationLevel,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            firstName: Hydrator::nullableString($data, 'first_name', 'Personal'),
            lastName: Hydrator::nullableString($data, 'last_name', 'Personal'),
            email: Hydrator::nullableString($data, 'email', 'Personal'),
            phone: Hydrator::nullableString($data, 'phone', 'Personal'),
            dob: Hydrator::nullableDate($data, 'dob', 'Personal'),
            ssn: Hydrator::nullableString($data, 'ssn', 'Personal'),
            hasSsn: Hydrator::bool($data, 'has_ssn', 'Personal'),
            driverLicense: Hydrator::nullableString($data, 'driver_license', 'Personal'),
            licenseState: Hydrator::nullableString($data, 'license_state', 'Personal'),
            activeMilitary: Hydrator::nullableBool($data, 'active_military', 'Personal'),
            militaryVeteran: Hydrator::nullableBool($data, 'military_veteran', 'Personal'),
            educationLevel: Hydrator::nullableEnum($data, 'education_level', 'Personal', EducationLevel::class),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }

    /**
     * Hides $ssn from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'ssn' => Redact::value($this->ssn),
        ]);
    }
}
