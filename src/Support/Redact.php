<?php

declare(strict_types=1);

namespace PayPossible\Support;

/**
 * Hides secrets (SSNs, passwords, card data, login tokens) in debug output.
 *
 * Generated classes with sensitive fields use it in __debugInfo(), which
 * var_dump(), print_r(), debuggers and Symfony's VarDumper read. It doesn't
 * affect json_encode() or var_export(): a request must still send the real
 * value.
 */
final class Redact
{
    public const string MASK = '[redacted]';

    /**
     * The mask in place of a value. `null` and `Omit::Value` are kept, since
     * whether a field is set is useful when debugging and reveals nothing.
     */
    public static function value(mixed $value): mixed
    {
        return $value === null || $value === Omit::Value ? $value : self::MASK;
    }
}
