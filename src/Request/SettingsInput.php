<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\Language;
use PayPossible\Support\Omit;

/**
 * Preferences to set. `account_type` is read-only and not accepted.
 */
final readonly class SettingsInput implements JsonSerializable
{
    /**
     * @param Language|string|null|Omit $language Preferred language code.
     * @param string|null|Omit $timezone Preferred time zone, as an IANA name. See `listTimezones`.
     */
    public function __construct(
        public Language|string|Omit|null $language = Omit::Value,
        public string|Omit|null $timezone = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'language' => $this->language,
            'timezone' => $this->timezone,
        ];
    }
}
