<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 403 `token_blacklisted`: the JWT was valid but has been revoked. Log in again.
 */
final class TokenBlacklistedException extends PermissionDeniedException {}
