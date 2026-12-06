<?php

declare(strict_types=1);

namespace PayPossible;

use InvalidArgumentException;
use PayPossible\Support\Sleeper;
use Psr\Clock\ClockInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * How the SDK reaches the API.
 *
 * Any PSR-18 client and PSR-17 factories may be given; those left out are
 * found with php-http/discovery among the installed packages. Timeouts and
 * proxies are configured on the HTTP client.
 *
 * Retries are off by default. With maxRetries above 0, a rate-limited
 * request (429) is retried after its Retry-After delay, and a GET, HEAD,
 * PUT, DELETE or OPTIONS request that failed with a 5xx status or a network
 * error is retried with exponential backoff. POST and PATCH requests are
 * never retried after a 5xx or network error, since they may have taken
 * effect.
 */
final readonly class ClientOptions
{
    /** The base URI, without a trailing slash, e.g. "https://app.paypossible.com". */
    public string $baseUri;

    /**
     * @param string          $baseUri       the API's scheme and host (and port, if any); defaults to production
     * @param ?string         $userAgent     your application's name and version, added to the User-Agent header
     * @param int             $maxRetries    how many times to retry a request that may succeed later; 0 disables retries
     * @param float           $maxRetryDelay the longest wait, in seconds, the SDK accepts before a retry; a longer
     *                                       Retry-After fails the request instead
     * @param ?ClockInterface $clock         the time, for JWT expiry and task deadlines; defaults to the system clock
     * @param ?Sleeper        $sleeper       pauses between retries and task polls; defaults to really sleeping
     *
     * @throws InvalidArgumentException when an option is out of range
     */
    public function __construct(
        string $baseUri = Environment::Production->value,
        public ?ClientInterface $httpClient = null,
        public ?RequestFactoryInterface $requestFactory = null,
        public ?StreamFactoryInterface $streamFactory = null,
        public ?string $userAgent = null,
        public int $maxRetries = 0,
        public float $maxRetryDelay = 60.0,
        public ?ClockInterface $clock = null,
        public ?Sleeper $sleeper = null,
    ) {
        $this->baseUri = self::validateBaseUri($baseUri);

        if ($userAgent !== null && preg_match('/[\x00-\x1F\x7F]/', $userAgent) === 1) {
            throw new InvalidArgumentException('The user agent must not contain control characters.');
        }
        if ($maxRetries < 0) {
            throw new InvalidArgumentException('maxRetries must be 0 or more.');
        }
        if ($maxRetryDelay < 0) {
            throw new InvalidArgumentException('maxRetryDelay must be 0 or more.');
        }
    }

    /**
     * Options for a hosted environment; the other options are as for the constructor.
     */
    public static function forEnvironment(
        Environment $environment,
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
        ?string $userAgent = null,
        int $maxRetries = 0,
        float $maxRetryDelay = 60.0,
        ?ClockInterface $clock = null,
        ?Sleeper $sleeper = null,
    ): self {
        return new self($environment->value, $httpClient, $requestFactory, $streamFactory, $userAgent, $maxRetries, $maxRetryDelay, $clock, $sleeper);
    }

    private static function validateBaseUri(string $baseUri): string
    {
        $parts = parse_url($baseUri);
        $scheme = is_array($parts) ? strtolower($parts['scheme'] ?? '') : '';

        if (!is_array($parts) || !in_array($scheme, ['http', 'https'], true) || ($parts['host'] ?? '') === '') {
            throw new InvalidArgumentException(sprintf('Invalid base URI "%s": expected e.g. "https://app.paypossible.com".', $baseUri));
        }
        if (isset($parts['query']) || isset($parts['fragment']) || isset($parts['user'])) {
            throw new InvalidArgumentException(sprintf('Invalid base URI "%s": it may not have credentials, a query or a fragment.', $baseUri));
        }

        return rtrim($baseUri, '/');
    }
}
