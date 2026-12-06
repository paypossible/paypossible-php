<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Omit;
use PayPossible\Support\Redact;

/**
 * A new account.
 */
final readonly class UserCreate implements JsonSerializable
{
    /**
     * @param string $email Email address. A confirmation email is sent to it.
     * @param string $firstName Given name.
     * @param string $lastName Family name.
     * @param string|null|Omit $username Login name. Generated from the name when omitted.
     * @param string|null|Omit $password Password, checked against the password rules (see `validatePassword`). Without one, the user logs in with one-time passcodes (`createOtp`) or sets a password with the website's "Forgot password" page; the API can't set a first password, because changing it requires `current_password`.
     * @param SettingsInput|null|Omit $settings Preferences.
     */
    public function __construct(
        public string $email,
        public string $firstName,
        public string $lastName,
        public string|Omit|null $username = Omit::Value,
        public string|Omit|null $password = Omit::Value,
        public SettingsInput|Omit|null $settings = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'email' => $this->email,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'username' => $this->username,
            'password' => $this->password,
            'settings' => $this->settings,
        ];
    }

    /**
     * Hides $password from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'password' => Redact::value($this->password),
        ]);
    }
}
