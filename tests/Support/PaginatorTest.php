<?php

declare(strict_types=1);

namespace PayPossible\Tests\Support;

use Http\Mock\Client as MockClient;
use PayPossible\Exception\UnexpectedResponseException;
use PayPossible\Support\Page;
use PayPossible\Support\Paginator;
use PayPossible\Tests\Fixtures\Http;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Paginator::class)]
#[CoversClass(Page::class)]
final class PaginatorTest extends TestCase
{
    private const string PAGE_2 = 'https://api.test/api/v2/leads?cursor=cD0y';
    private const string PAGE_3 = 'https://api.test/api/v2/leads?cursor=cD0z';

    public function testPageFromArrayReadsEveryField(): void
    {
        $page = Page::fromArray(
            ['next' => self::PAGE_2, 'previous' => null, 'results' => [['id' => 'a']], 'count' => 10000, 'count_capped' => true],
            self::hydrate(...),
        );

        self::assertSame(['a'], $page->results);
        self::assertSame(self::PAGE_2, $page->next);
        self::assertNull($page->previous);
        self::assertSame(10000, $page->count);
        self::assertTrue($page->countCapped);
        self::assertTrue($page->hasNext());
    }

    public function testPageWithoutCountHasNulls(): void
    {
        $page = Page::fromArray(['next' => null, 'previous' => null, 'results' => [], 'count' => null, 'count_capped' => null], self::hydrate(...));

        self::assertNull($page->count);
        self::assertNull($page->countCapped);
        self::assertFalse($page->hasNext());
    }

    public function testPageRejectsMissingResults(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        Page::fromArray(['next' => null], self::hydrate(...));
    }

    public function testPageRejectsNonObjectResult(): void
    {
        $this->expectException(UnexpectedResponseException::class);

        Page::fromArray(['results' => ['a']], self::hydrate(...));
    }

    public function testFollowsNextLinksUntilTheLastPage(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, self::pageBody(['b', 'c'], self::PAGE_3)));
        $client->addResponse(Http::json(200, self::pageBody(['d'], null)));

        $paginator = self::paginator($client, self::pageBody(['a'], self::PAGE_2));

        self::assertSame(['a', 'b', 'c', 'd'], iterator_to_array($paginator));
        self::assertCount(2, $client->getRequests());
        self::assertSame(self::PAGE_2, (string) $client->getRequests()[0]->getUri());
        self::assertSame(self::PAGE_3, (string) $client->getRequests()[1]->getUri());
    }

    public function testPagesYieldsEachPage(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, self::pageBody(['b'], null)));

        $pages = iterator_to_array(self::paginator($client, self::pageBody(['a'], self::PAGE_2))->pages());

        self::assertCount(2, $pages);
        self::assertSame(['b'], $pages[1]->results);
    }

    public function testFirstPageNeedsNoRequest(): void
    {
        $client = Http::mockClient();

        $paginator = self::paginator($client, array_merge(self::pageBody(['a'], self::PAGE_2), ['count' => 42, 'count_capped' => false]));

        self::assertSame(42, $paginator->firstPage()->count);
        self::assertFalse($paginator->firstPage()->countCapped);
        self::assertSame([], $client->getRequests());
    }

    public function testStopsLazily(): void
    {
        $client = Http::mockClient();

        foreach (self::paginator($client, self::pageBody(['a'], self::PAGE_2)) as $item) {
            self::assertSame('a', $item);
            break;
        }

        self::assertSame([], $client->getRequests());
    }

    public function testRefusesNextLinkOnAnotherHost(): void
    {
        $paginator = self::paginator(Http::mockClient(), self::pageBody(['a'], 'https://evil.test/api/v2/leads?cursor=x'));

        $this->expectException(UnexpectedResponseException::class);

        iterator_to_array($paginator);
    }

    public function testRefusesRepeatedNextLink(): void
    {
        $client = Http::mockClient();
        $client->addResponse(Http::json(200, self::pageBody(['b'], self::PAGE_2)));

        $paginator = self::paginator($client, self::pageBody(['a'], self::PAGE_2));

        $this->expectException(UnexpectedResponseException::class);

        iterator_to_array($paginator);
    }

    /**
     * @param array<mixed> $firstPage
     *
     * @return Paginator<string>
     */
    private static function paginator(MockClient $client, array $firstPage): Paginator
    {
        return new Paginator(Http::transport($client), Page::fromArray($firstPage, self::hydrate(...)), self::hydrate(...));
    }

    /**
     * @param list<string> $ids
     *
     * @return array<string, mixed>
     */
    private static function pageBody(array $ids, ?string $next): array
    {
        return [
            'next' => $next,
            'previous' => null,
            'results' => array_map(static fn(string $id): array => ['id' => $id], $ids),
            'count' => null,
            'count_capped' => null,
        ];
    }

    /**
     * @param array<mixed> $data
     */
    private static function hydrate(array $data): string
    {
        $id = $data['id'] ?? null;
        self::assertIsString($id);

        return $id;
    }
}
