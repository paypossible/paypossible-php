<?php

declare(strict_types=1);

namespace PayPossible\Tests\Conformance;

use PayPossible\Enum\ErrorCode;
use PayPossible\Tests\Fixtures\SpecExamples;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\TestCase;

/**
 * Every operation's error responses, shared or its own, are consistent:
 * their codes are ones the SDK knows, belong to the response's status, and
 * each has an example.
 */
#[CoversNothing]
final class ErrorResponsesTest extends TestCase
{
    /**
     * @param array<mixed> $response
     */
    #[DataProviderExternal(SpecExamples::class, 'errorResponses')]
    public function testCodesAreKnownAndBelongToTheStatus(int $status, array $response): void
    {
        $statuses = SpecExamples::errorCodeStatuses();
        $fieldErrors = str_contains((string) json_encode(SpecExamples::dig($response, ['content', 'application/json', 'schema']), JSON_UNESCAPED_SLASHES), '#/components/schemas/ValidationErrors');
        self::assertTrue(self::codes($response) !== [] || $fieldErrors, 'Documents no error codes or field errors.');

        foreach (self::codes($response) as $code) {
            self::assertNotNull(ErrorCode::tryFrom($code), sprintf('Unknown error code "%s".', $code));
            self::assertSame($statuses[$code] ?? null, $status, sprintf('"%s" is documented for another status.', $code));
        }
    }

    /**
     * @param array<mixed> $response
     */
    #[DataProviderExternal(SpecExamples::class, 'errorResponses')]
    public function testEveryCodeHasAnExample(int $status, array $response): void
    {
        $examples = SpecExamples::dig($response, ['content', 'application/json', 'examples']);
        $exampleCodes = [];
        foreach (is_array($examples) ? $examples : [] as $example) {
            $code = is_array($example) && is_array($example['value'] ?? null) ? ($example['value']['code'] ?? null) : null;
            if (is_string($code)) {
                $exampleCodes[] = $code;
            }
        }

        $codes = self::codes($response);
        sort($codes);
        sort($exampleCodes);
        self::assertSame($codes, $exampleCodes);
    }

    public function testRateLimitsSayWhenToRetry(): void
    {
        $rateLimits = 0;
        foreach (SpecExamples::errorResponses() as $where => [$status, $response]) {
            if ($status === 429) {
                ++$rateLimits;
                self::assertIsArray(SpecExamples::dig($response, ['headers', 'Retry-After']), $where . ': RateLimitedException::retryAfter() reads it.');
            }
        }

        self::assertGreaterThan(0, $rateLimits);
    }

    public function testEverySharedResponseIsUsed(): void
    {
        $unused = array_diff(SpecExamples::sharedResponseNames(), SpecExamples::referencedResponseNames());

        self::assertSame([], array_values($unused), 'Their examples would go untested.');
    }

    /**
     * @param array<mixed> $response
     *
     * @return list<string>
     */
    private static function codes(array $response): array
    {
        $codes = $response['x-error-codes'] ?? [];

        return is_array($codes) ? array_values(array_filter($codes, is_string(...))) : [];
    }
}
