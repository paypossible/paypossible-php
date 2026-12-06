<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

use RuntimeException;

/**
 * Turns API names into PHP identifiers.
 */
final class Naming
{
    /**
     * `callback_url` → `callbackUrl`, `date_created__gte` → `dateCreatedGte`.
     */
    public static function camel(string $name): string
    {
        return lcfirst(self::pascal($name));
    }

    /**
     * `selected_offer` → `SelectedOffer`, `bi-week` → `BiWeek`,
     * `soleProprietorship` → `SoleProprietorship`.
     */
    public static function pascal(string $name): string
    {
        $words = preg_split('/[^A-Za-z0-9]+/', (string) preg_replace('/([a-z0-9])([A-Z])/', '$1 $2', $name), -1, PREG_SPLIT_NO_EMPTY);
        if ($words === false || $words === []) {
            throw new RuntimeException(sprintf('Cannot make an identifier from "%s".', $name));
        }

        return self::identifier(implode('', array_map(
            static fn(string $word): string => ucfirst(strtolower($word)),
            $words,
        )), $name);
    }

    /**
     * An enum case name for a value. All-caps codes stay as they are (`AL`)
     * and the empty value means "not determined".
     */
    public static function enumCase(string $value): string
    {
        if ($value === '') {
            return 'Undetermined';
        }
        if (preg_match('/^[A-Z][A-Z0-9]*$/', $value) === 1) {
            return $value;
        }

        return self::pascal($value);
    }

    /**
     * An ordering value's case name: `-date_created` → `DateCreatedDesc`,
     * `date_created` → `DateCreatedAsc`.
     */
    public static function orderingCase(string $value): string
    {
        return str_starts_with($value, '-')
            ? self::pascal(substr($value, 1)) . 'Desc'
            : self::pascal($value) . 'Asc';
    }

    /**
     * @param list<string> $names
     *
     * @throws RuntimeException when two names are the same
     */
    public static function assertUnique(array $names, string $where): void
    {
        $duplicates = array_keys(array_filter(array_count_values($names), static fn(int $count): bool => $count > 1));
        if ($duplicates !== []) {
            throw new RuntimeException(sprintf('Name collision in %s: %s.', $where, implode(', ', $duplicates)));
        }
    }

    private static function identifier(string $identifier, string $source): string
    {
        if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $identifier) !== 1) {
            throw new RuntimeException(sprintf('"%s" gives the invalid identifier "%s".', $source, $identifier));
        }

        return $identifier;
    }
}
