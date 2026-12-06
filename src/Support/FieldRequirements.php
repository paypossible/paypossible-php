<?php

declare(strict_types=1);

namespace PayPossible\Support;

/**
 * Which application fields are required, as a merchant's `ping_fields` or an
 * offer's `apply_fields` give them: field name → `true` when required, or a
 * nested object for a group of fields.
 *
 *     $merchant->pingFields->requires('personal.ssn');  // true
 *     $merchant->pingFields->paths();                    // ['merchant', 'personal.first_name', …]
 */
final readonly class FieldRequirements
{
    /**
     * @param array<mixed> $fields the map as the API gave it
     */
    private function __construct(private array $fields) {}

    /**
     * @param array<mixed> $fields
     */
    public static function fromArray(array $fields): self
    {
        return new self($fields);
    }

    /**
     * Whether the field at a dotted path (e.g. "personal.ssn") is required.
     */
    public function requires(string $path): bool
    {
        return in_array($path, $this->paths(), true);
    }

    /**
     * Every required field, as dotted paths, in the API's order.
     *
     * @return list<string>
     */
    public function paths(): array
    {
        return self::collect($this->fields, '');
    }

    /**
     * The requirements inside a group, e.g. section('personal'); empty when
     * the group isn't there.
     */
    public function section(string $name): self
    {
        $section = $this->fields[$name] ?? null;

        return new self(is_array($section) ? $section : []);
    }

    /**
     * True when nothing is required, e.g. a merchant without active lending programs.
     */
    public function isEmpty(): bool
    {
        return $this->paths() === [];
    }

    /**
     * @return array<mixed> the map as the API gave it
     */
    public function toArray(): array
    {
        return $this->fields;
    }

    /**
     * @param array<mixed> $fields
     *
     * @return list<string>
     */
    private static function collect(array $fields, string $prefix): array
    {
        $paths = [];
        foreach ($fields as $name => $value) {
            $path = $prefix . $name;
            if ($value === true) {
                $paths[] = $path;
            } elseif (is_array($value)) {
                array_push($paths, ...self::collect($value, $path . '.'));
            }
        }

        return $paths;
    }
}
