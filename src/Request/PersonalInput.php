<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use DateTimeInterface;
use JsonSerializable;
use PayPossible\Enum\EducationLevel;
use PayPossible\Enum\USState;
use PayPossible\Support\Omit;
use PayPossible\Support\Redact;

/**
 * The applicant.
 */
final readonly class PersonalInput implements JsonSerializable
{
    /**
     * @param string|null|Omit $firstName Given name. Not blank.
     * @param string|null|Omit $lastName Family name. Not blank.
     * @param string|null|Omit $email Email address. Not blank. Anonymous callers may not use one registered to an account; consumers may not use another account's.
     * @param string|null|Omit $phone Phone number; US national format is accepted. Stored as E.164.
     * @param DateTimeInterface|string|null|Omit $dob Date of birth; at least 18 years ago.
     * @param string|null|Omit $ssn Social Security number, 9 digits. Returned only to the applicant, staff and admins of the merchant's business.
     * @param string|null|Omit $driverLicense Driver's license number.
     * @param USState|string|null|Omit $licenseState State that issued the license.
     * @param bool|null|Omit $activeMilitary Serving in the US military.
     * @param bool|null|Omit $militaryVeteran A US military veteran.
     * @param EducationLevel|string|null|Omit $educationLevel Highest education completed.
     * @param string|null|Omit $password Only for createLead: the password for the applicant's new account, when one is created. Ignored everywhere else. Never returned.
     */
    public function __construct(
        public string|Omit|null $firstName = Omit::Value,
        public string|Omit|null $lastName = Omit::Value,
        public string|Omit|null $email = Omit::Value,
        public string|Omit|null $phone = Omit::Value,
        public DateTimeInterface|string|Omit|null $dob = Omit::Value,
        public string|Omit|null $ssn = Omit::Value,
        public string|Omit|null $driverLicense = Omit::Value,
        public USState|string|Omit|null $licenseState = Omit::Value,
        public bool|Omit|null $activeMilitary = Omit::Value,
        public bool|Omit|null $militaryVeteran = Omit::Value,
        public EducationLevel|string|Omit|null $educationLevel = Omit::Value,
        public string|Omit|null $password = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'dob' => $this->dob instanceof DateTimeInterface ? $this->dob->format('Y-m-d') : $this->dob,
            'ssn' => $this->ssn,
            'driver_license' => $this->driverLicense,
            'license_state' => $this->licenseState,
            'active_military' => $this->activeMilitary,
            'military_veteran' => $this->militaryVeteran,
            'education_level' => $this->educationLevel,
            'password' => $this->password,
        ];
    }

    /**
     * Hides $ssn, $password from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'ssn' => Redact::value($this->ssn),
            'password' => Redact::value($this->password),
        ]);
    }
}
