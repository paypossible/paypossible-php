<?php

declare(strict_types=1);

namespace PayPossible\Http;

use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use InvalidArgumentException;
use JsonException;
use PayPossible\Auth\Credentials;
use PayPossible\Auth\RefreshableCredentials;
use PayPossible\ClientOptions;
use PayPossible\Exception\ApiException;
use PayPossible\Exception\AuthenticationException;
use PayPossible\Exception\RateLimitedException;
use PayPossible\Exception\ServerException;
use PayPossible\Exception\TransportException;
use PayPossible\Exception\UnexpectedResponseException;
use PayPossible\Support\Sleeper;
use PayPossible\Support\SystemClock;
use PayPossible\Support\SystemSleeper;
use PayPossible\Version;
use Psr\Clock\ClockInterface;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Sends requests to the API and turns responses into data or exceptions.
 *
 * Every request carries JSON `Accept`, the SDK's `User-Agent` and the
 * caller's credentials. A 2xx response's JSON body is decoded; an error
 * status becomes an ApiException subclass.
 *
 * Two kinds of retry happen here. Credentials that can refresh themselves
 * (a JWT) get one refresh and one resend after a 401 `authentication_failed`.
 * With ClientOptions::$maxRetries above 0, rate-limited requests and
 * idempotent requests that hit a 5xx or network error are retried; see
 * ClientOptions.
 */
final class Transport
{
    /** Methods that can be repeated safely after a 5xx or network error. */
    private const array IDEMPOTENT_METHODS = ['GET', 'HEAD', 'PUT', 'DELETE', 'OPTIONS'];

    private const float BACKOFF_BASE = 0.5;

    private const float BACKOFF_MAX = 8.0;

    private readonly ClockInterface $clock;

    private readonly Sleeper $sleeper;

    private readonly ClientInterface $httpClient;

    private readonly RequestFactoryInterface $requestFactory;

    private readonly StreamFactoryInterface $streamFactory;

    private readonly string $userAgent;

    public function __construct(
        private readonly Credentials $credentials,
        private readonly ClientOptions $options = new ClientOptions(),
    ) {
        $this->httpClient = $options->httpClient ?? Psr18ClientDiscovery::find();
        $this->requestFactory = $options->requestFactory ?? Psr17FactoryDiscovery::findRequestFactory();
        $this->streamFactory = $options->streamFactory ?? Psr17FactoryDiscovery::findStreamFactory();
        $this->clock = $options->clock ?? new SystemClock();
        $this->sleeper = $options->sleeper ?? new SystemSleeper();

        $userAgent = sprintf('paypossible-php/%s PHP/%s', Version::SDK, PHP_VERSION);
        $this->userAgent = $options->userAgent === null ? $userAgent : $userAgent . ' ' . $options->userAgent;
    }

    /**
     * @param string               $path  an API path starting with "/", e.g. "/api/v2/leads"
     * @param array<string, mixed> $query see QueryEncoder
     * @param mixed                $body  the JSON body; null sends no body, an empty array sends `{}`
     *
     * @throws ApiException                for an error status
     * @throws TransportException          when no response arrived
     * @throws UnexpectedResponseException for a response the SDK can't use
     */
    public function request(string $method, string $path, array $query = [], mixed $body = null): ApiResponse
    {
        if (!str_starts_with($path, '/')) {
            throw new InvalidArgumentException(sprintf('API path "%s" must start with "/".', $path));
        }

        $uri = $this->options->baseUri . $path;
        $queryString = QueryEncoder::encode($query);
        if ($queryString !== '') {
            $uri .= '?' . $queryString;
        }

        $request = $this->requestFactory->createRequest($method, $uri);
        if ($body !== null) {
            $request = $request
                ->withHeader('Content-Type', 'application/json')
                ->withBody($this->streamFactory->createStream(JsonEncoder::encode($body)));
        }

        return $this->send($request);
    }

    /**
     * GETs an absolute URL the API gave, such as a page's `next` link.
     *
     * The URL must be on the configured API host, so credentials are never
     * sent anywhere else.
     *
     * @throws ApiException                for an error status
     * @throws TransportException          when no response arrived
     * @throws UnexpectedResponseException when the URL is on another host, or the response can't be used
     */
    public function getAbsolute(string $url): ApiResponse
    {
        if (!$this->isApiUrl($url)) {
            throw new UnexpectedResponseException(sprintf(
                'Refusing to follow "%s": it is not on the API host %s.',
                $url,
                $this->options->baseUri,
            ));
        }

        return $this->send($this->requestFactory->createRequest('GET', $url));
    }

    public function clock(): ClockInterface
    {
        return $this->clock;
    }

    public function sleeper(): Sleeper
    {
        return $this->sleeper;
    }

    private function send(RequestInterface $request): ApiResponse
    {
        $request = $request
            ->withHeader('Accept', 'application/json')
            ->withHeader('User-Agent', $this->userAgent);

        $attempt = 0;
        $refreshed = false;

        while (true) {
            try {
                return $this->sendOnce($this->credentials->authenticate($request));
            } catch (AuthenticationException $e) {
                if ($refreshed || !$this->canRefreshAfter($e) || !self::rewind($request)) {
                    throw $e;
                }
                $refreshed = true;
            } catch (RateLimitedException $e) {
                $delay = $e->retryAfter($this->clock->now()) ?? $this->backoff($attempt);
                if ($attempt >= $this->options->maxRetries || $delay > $this->options->maxRetryDelay || !self::rewind($request)) {
                    throw $e;
                }
                $this->sleeper->sleep($delay);
                ++$attempt;
            } catch (ServerException|TransportException $e) {
                if ($attempt >= $this->options->maxRetries || !self::isIdempotent($request) || !self::rewind($request)) {
                    throw $e;
                }
                $this->sleeper->sleep($this->backoff($attempt));
                ++$attempt;
            }
        }
    }

    private function sendOnce(RequestInterface $request): ApiResponse
    {
        try {
            $response = $this->httpClient->sendRequest($request);
        } catch (ClientExceptionInterface $e) {
            throw new TransportException($request, $e);
        }

        return $this->handle($request, $response);
    }

    /**
     * Whether a 401 may be cured by refreshing the credentials (and does the refresh).
     */
    private function canRefreshAfter(AuthenticationException $e): bool
    {
        return $this->credentials instanceof RefreshableCredentials
            && $e->is('authentication_failed')
            && $this->credentials->refresh();
    }

    private function backoff(int $attempt): float
    {
        return min(self::BACKOFF_BASE * (2 ** $attempt), self::BACKOFF_MAX);
    }

    private static function isIdempotent(RequestInterface $request): bool
    {
        return in_array(strtoupper($request->getMethod()), self::IDEMPOTENT_METHODS, true);
    }

    /**
     * Readies the body to be sent again; false when it can't be.
     */
    private static function rewind(RequestInterface $request): bool
    {
        $body = $request->getBody();
        if ($body->isSeekable()) {
            $body->rewind();

            return true;
        }

        return $body->getSize() === 0;
    }

    private function handle(RequestInterface $request, ResponseInterface $response): ApiResponse
    {
        $status = $response->getStatusCode();
        $success = $status >= 200 && $status < 300;
        $body = (string) $response->getBody();

        $data = null;
        if (trim($body) !== '') {
            try {
                $data = JsonEncoder::decode($body);
            } catch (JsonException $e) {
                if ($success) {
                    throw new UnexpectedResponseException(
                        sprintf('The %d response body is not valid JSON.', $status),
                        $response,
                        $e,
                    );
                }
            }
        }

        if ($success) {
            return new ApiResponse($response, $data);
        }

        if ($status >= 400) {
            throw ErrorMapper::fromResponse($request, $response, $data);
        }

        throw new UnexpectedResponseException(
            sprintf('Unexpected %d response from %s %s.', $status, $request->getMethod(), $request->getUri()->getPath()),
            $response,
        );
    }

    private function isApiUrl(string $url): bool
    {
        $target = parse_url($url);
        $base = parse_url($this->options->baseUri);
        if (!is_array($target) || !is_array($base)) {
            return false;
        }

        $targetScheme = strtolower($target['scheme'] ?? '');
        $baseScheme = strtolower($base['scheme'] ?? '');

        return $targetScheme === $baseScheme
            && strtolower($target['host'] ?? '') === strtolower($base['host'] ?? '')
            && ($target['port'] ?? self::defaultPort($targetScheme)) === ($base['port'] ?? self::defaultPort($baseScheme))
            && !isset($target['user']);
    }

    private static function defaultPort(string $scheme): int
    {
        return $scheme === 'http' ? 80 : 443;
    }
}
