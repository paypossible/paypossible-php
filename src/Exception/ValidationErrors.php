<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use ArrayIterator;
use Countable;
use IteratorAggregate;
use PayPossible\Enum\FieldErrorCode;
use Traversable;

/**
 * The field errors from a 400 response (the spec's `ValidationErrors`),
 * keyed by dotted field path.
 *
 * The API nests errors like its input: a nested object's errors sit under its
 * field, and a list's under its field as a list with one entry per item
 * (`{}` for items without errors). This class flattens that tree:
 *
 *     {"personal": {"ssn": [...]}, "items": [{}, {"price": [...]}]}
 *
 * gives the paths "personal.ssn" and "items.1.price". Problems with the input
 * as a whole are under "non_field_errors"; see nonField().
 *
 * @implements IteratorAggregate<string, list<FieldError>>
 */
final class ValidationErrors implements IteratorAggregate, Countable
{
    public const string NON_FIELD = 'non_field_errors';

    /** @var array<string, list<FieldError>> */
    private array $errors = [];

    /**
     * @param mixed $body the decoded 400 response body
     */
    public function __construct(mixed $body)
    {
        if (is_array($body)) {
            $this->collect($body, '');
        }
    }

    /**
     * @return list<FieldError>
     */
    public function get(string $path): array
    {
        return $this->errors[$path] ?? [];
    }

    public function has(string $path): bool
    {
        return isset($this->errors[$path]);
    }

    /**
     * Whether any field (or the field at $path) has an error with this code.
     */
    public function hasCode(FieldErrorCode|string $code, ?string $path = null): bool
    {
        $errors = $path === null ? array_merge(...array_values($this->errors)) : $this->get($path);
        foreach ($errors as $error) {
            if ($error->is($code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Errors about the input as a whole.
     *
     * @return list<FieldError>
     */
    public function nonField(): array
    {
        return $this->get(self::NON_FIELD);
    }

    /**
     * @return list<string>
     */
    public function paths(): array
    {
        return array_keys($this->errors);
    }

    /**
     * @return array<string, list<FieldError>>
     */
    public function all(): array
    {
        return $this->errors;
    }

    public function first(): ?FieldError
    {
        foreach ($this->errors as $errors) {
            return $errors[0];
        }

        return null;
    }

    public function isEmpty(): bool
    {
        return $this->errors === [];
    }

    /**
     * The number of paths with errors.
     */
    public function count(): int
    {
        return count($this->errors);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->errors);
    }

    /**
     * @param array<mixed> $node
     */
    private function collect(array $node, string $prefix): void
    {
        foreach ($node as $key => $value) {
            $path = $prefix === '' ? (string) $key : $prefix . '.' . $key;

            if (!is_array($value) || $value === []) {
                continue;
            }

            if (array_is_list($value)) {
                $this->collectList($value, $path);
            } else {
                $this->collect($value, $path);
            }
        }
    }

    /**
     * A list is either the field's own errors, or one entry per list item.
     *
     * @param list<mixed> $list
     */
    private function collectList(array $list, string $path): void
    {
        $own = [];
        foreach ($list as $index => $item) {
            $error = self::toFieldError($item);
            if ($error !== null) {
                $own[] = $error;
            } elseif (is_array($item) && $item !== []) {
                $this->collect($item, $path . '.' . $index);
            }
        }

        if ($own !== []) {
            $this->errors[$path] = $own;
        }
    }

    /**
     * A field error is an object whose code and message are strings. An item
     * whose own `code` or `message` field has errors holds lists there instead.
     */
    private static function toFieldError(mixed $item): ?FieldError
    {
        if (!is_array($item) || !isset($item['code'], $item['message'])) {
            return null;
        }
        if (!is_string($item['code']) || !is_string($item['message'])) {
            return null;
        }

        return new FieldError($item['code'], $item['message']);
    }
}
