<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

/**
 * Fields whose values must not appear in debug output: SSNs, full bank
 * account numbers, card data, passwords, passcodes and login tokens
 * (including URLs that carry one).
 */
final class Sensitive
{
    /** Sensitive wherever they appear, so new schemas are covered too. */
    public const array NAMES = [
        'account_number',
        'app_url',
        'apply_url',
        'current_password',
        'cvv',
        'order_url',
        'password',
        'ssn',
        'token',
    ];

    /** Sensitive only in these schemas, where the name alone is too generic. */
    public const array FIELDS = [
        'DebitCardInput.number',
        'OTPVerify.code',
        'ValidateOTPInput.code',
    ];

    public static function is(string $schema, string $key): bool
    {
        return in_array($key, self::NAMES, true) || in_array($schema . '.' . $key, self::FIELDS, true);
    }
}
