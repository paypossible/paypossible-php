<?php

declare(strict_types=1);

namespace PayPossible\Auth;

use InvalidArgumentException;
use Psr\Http\Message\RequestInterface;

/**
 * API token authentication: `Authorization: Token <token>`.
 *
 * API tokens don't expire; a user may hold up to five.
 */
final readonly class TokenAuth implements Credentials
{
    private string $token;

    /**
     * @throws InvalidArgumentException when the token is empty or contains
     *                                  whitespace or control characters
     */
    public function __construct(string $token)
    {
        if ($token === '' || preg_match('/[\s\x00-\x1F\x7F]/', $token) === 1) {
            throw new InvalidArgumentException('An API token must be non-empty and contain no whitespace or control characters.');
        }

        $this->token = $token;
    }

    public function authenticate(RequestInterface $request): RequestInterface
    {
        return $request->withHeader('Authorization', 'Token ' . $this->token);
    }

    /**
     * Keeps the token out of var_dump() and print_r() output.
     *
     * @return array{token: string}
     */
    public function __debugInfo(): array
    {
        return ['token' => '[redacted]'];
    }
}
