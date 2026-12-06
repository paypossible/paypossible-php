<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\Language;

/**
 * All preferences. `account_type` is read-only and not accepted.
 */
final readonly class SettingsReplace implements JsonSerializable
{
    /**
     * @param Language|string $language Preferred language code.
     * @param string $timezone Preferred time zone, as an IANA name. See `listTimezones`.
     */
    public function __construct(
        public Language|string $language,
        public string $timezone,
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
