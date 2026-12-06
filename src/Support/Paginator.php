<?php

declare(strict_types=1);

namespace PayPossible\Support;

use Closure;
use Generator;
use IteratorAggregate;
use PayPossible\Exception\UnexpectedResponseException;
use PayPossible\Http\Transport;

/**
 * Walks a list page by page, following each page's `next` link as given.
 *
 * The first page is already loaded, so its count is available right away;
 * later pages are fetched as iteration reaches them. Iterating the paginator
 * yields every result across all pages.
 *
 * @template T
 *
 * @implements IteratorAggregate<int, T>
 */
final class Paginator implements IteratorAggregate
{
    /** @var Closure(array<mixed>): T */
    private readonly Closure $hydrate;

    /**
     * @param Page<T>                           $firstPage
     * @param callable(array<mixed>): T $hydrate
     */
    public function __construct(
        private readonly Transport $transport,
        private readonly Page $firstPage,
        callable $hydrate,
    ) {
        $this->hydrate = $hydrate(...);
    }

    /**
     * @return Page<T>
     */
    public function firstPage(): Page
    {
        return $this->firstPage;
    }

    /**
     * @return Generator<int, Page<T>>
     *
     * @throws UnexpectedResponseException when a `next` link is on another host or repeats
     */
    public function pages(): Generator
    {
        $page = $this->firstPage;
        $seen = [];

        while (true) {
            yield $page;

            if ($page->next === null) {
                return;
            }
            if (isset($seen[$page->next])) {
                throw new UnexpectedResponseException(sprintf('Pagination loop: "%s" was already fetched.', $page->next));
            }
            $seen[$page->next] = true;

            $page = Page::fromArray($this->transport->getAbsolute($page->next)->object(), $this->hydrate);
        }
    }

    /**
     * @return Generator<int, T>
     */
    public function items(): Generator
    {
        // Keys run on across pages, so iterator_to_array() keeps every item.
        $index = 0;
        foreach ($this->pages() as $page) {
            foreach ($page->results as $item) {
                yield $index++ => $item;
            }
        }
    }

    /**
     * @return Generator<int, T>
     */
    public function getIterator(): Generator
    {
        return $this->items();
    }
}
