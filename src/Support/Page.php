<?php

declare(strict_types=1);

namespace PayPossible\Support;

use PayPossible\Exception\UnexpectedResponseException;

/**
 * One page of a list.
 *
 * `count` and `countCapped` are only set on a first page requested with
 * `count=true`; the count stops at 10,000, and `countCapped` says when there
 * are more.
 *
 * @template T
 */
final readonly class Page
{
    /**
     * @param list<T> $results
     * @param ?string $next     URL of the next page; null on the last page
     * @param ?string $previous URL of the previous page; null on the first page
     */
    public function __construct(
        public array $results,
        public ?string $next,
        public ?string $previous,
        public ?int $count,
        public ?bool $countCapped,
    ) {}

    /**
     * @template TItem
     *
     * @param array<mixed>                  $data    a decoded page body
     * @param callable(array<mixed>): TItem  $hydrate builds one result from its JSON object
     *
     * @return self<TItem>
     *
     * @throws UnexpectedResponseException when the data isn't a page
     */
    public static function fromArray(array $data, callable $hydrate): self
    {
        $results = $data['results'] ?? null;
        if (!is_array($results) || !array_is_list($results)) {
            throw new UnexpectedResponseException('Expected a page with a "results" list.');
        }

        $items = [];
        foreach ($results as $result) {
            if (!is_array($result)) {
                throw new UnexpectedResponseException('Expected each page result to be a JSON object.');
            }
            $items[] = $hydrate($result);
        }

        return new self(
            $items,
            self::optionalString($data, 'next'),
            self::optionalString($data, 'previous'),
            is_int($data['count'] ?? null) ? $data['count'] : null,
            is_bool($data['count_capped'] ?? null) ? $data['count_capped'] : null,
        );
    }

    public function hasNext(): bool
    {
        return $this->next !== null;
    }

    /**
     * @param array<mixed> $data
     */
    private static function optionalString(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }
}
