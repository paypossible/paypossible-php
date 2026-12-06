<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Request;
use Nyholm\Psr7\Response;
use PayPossible\Auth\Credentials;
use PayPossible\Auth\TokenAuth;
use PayPossible\ClientOptions;
use PayPossible\Http\Transport;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Builders for HTTP test doubles.
 */
final class Http
{
    public const string BASE_URI = 'https://api.test';

    public static function mockClient(): MockClient
    {
        return new MockClient(new Psr17Factory());
    }

    public static function transport(
        MockClient $client,
        Credentials $credentials = new TokenAuth('test-token'),
        ?string $userAgent = null,
    ): Transport {
        $factory = new Psr17Factory();

        return new Transport($credentials, new ClientOptions(self::BASE_URI, $client, $factory, $factory, $userAgent));
    }

    /**
     * @param array<string, string> $headers
     */
    public static function json(int $status, mixed $body, array $headers = []): ResponseInterface
    {
        return new Response(
            $status,
            ['Content-Type' => 'application/json'] + $headers,
            json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES),
        );
    }

    /**
     * @param array<string, string> $headers
     */
    public static function raw(int $status, string $body = '', array $headers = [], string $reason = ''): ResponseInterface
    {
        return new Response($status, $headers, $body, '1.1', $reason === '' ? null : $reason);
    }

    public static function request(string $method = 'GET', string $path = '/api/v2/leads'): RequestInterface
    {
        return new Request($method, self::BASE_URI . $path);
    }
}
