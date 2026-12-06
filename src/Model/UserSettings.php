<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\AccountType;
use PayPossible\Support\Hydrator;

/**
 * Account preferences.
 */
final readonly class UserSettings
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['account_type', 'language', 'timezone'];

    /**
     * @param AccountType|string|null $accountType The kind of account. Set by PayPossible; read-only.
     * @param string $language Preferred language, as a language code.
     * @param string $timezone Preferred time zone, as an IANA name.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public AccountType|string|null $accountType,
        public string $language,
        public string $timezone,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            accountType: Hydrator::nullableEnum($data, 'account_type', 'UserSettings', AccountType::class),
            language: Hydrator::string($data, 'language', 'UserSettings'),
            timezone: Hydrator::string($data, 'timezone', 'UserSettings'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
