<?php

declare(strict_types=1);

namespace PayPossible\Auth;

use Psr\Http\Message\RequestInterface;

/**
 * Adds a caller's credentials to each API request.
 */
interface Credentials
{
    public function authenticate(RequestInterface $request): RequestInterface;
}
