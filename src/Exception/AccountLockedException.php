<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 403 `account_locked`: too many failed password logins; the account unlocks after an hour.
 */
final class AccountLockedException extends PermissionDeniedException {}
