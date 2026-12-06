<?php

declare(strict_types=1);

namespace PayPossible\Auth;

/**
 * Credentials that can renew themselves, such as a JWT. After a 401
 * `authentication_failed`, the transport calls refresh() once and, when it
 * returns true, sends the request again with the renewed credentials.
 */
interface RefreshableCredentials extends Credentials
{
    /**
     * Renews the credentials.
     *
     * @return bool true when they were renewed and the request is worth sending again
     */
    public function refresh(): bool;
}
