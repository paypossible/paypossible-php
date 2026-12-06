<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use Throwable;

/**
 * Implemented by every exception the SDK throws for a failed API call, so
 * callers can catch them all with one type.
 */
interface PayPossibleException extends Throwable {}
