<?php

declare(strict_types=1);

namespace PayPossible\Auth;

use Psr\Http\Message\RequestInterface;

/**
 * No credentials, for the endpoints that accept anonymous callers (signing
 * up, creating a lead, one-time passcodes, the public catalog and merchant
 * search, and logging in).
 */
final readonly class Anonymous implements Credentials
{
    public function authenticate(RequestInterface $request): RequestInterface
    {
        return $request;
    }
}
