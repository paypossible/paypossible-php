<?php

declare(strict_types=1);

namespace PayPossible\Tests\Fixtures;

use PayPossible\Auth\RefreshableCredentials;
use Psr\Http\Message\RequestInterface;

/**
 * Credentials that hand out the given tokens in turn, one per successful
 * refresh, and count refreshes.
 */
final class StubRefreshableCredentials implements RefreshableCredentials
{
    public int $refreshes = 0;

    /**
     * @param non-empty-list<string> $tokens
     */
    public function __construct(
        private array $tokens,
        private readonly bool $refreshSucceeds,
    ) {}

    public function authenticate(RequestInterface $request): RequestInterface
    {
        return $request->withHeader('Authorization', 'Bearer ' . $this->tokens[0]);
    }

    public function refresh(): bool
    {
        ++$this->refreshes;
        if ($this->refreshSucceeds && count($this->tokens) > 1) {
            array_shift($this->tokens);
        }

        return $this->refreshSucceeds;
    }
}
