<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use InvalidArgumentException;

/**
 * A webhook body isn't a PayPossible status webhook: not JSON, or missing
 * or mistyped fields. Answer such requests with a 400.
 */
final class InvalidWebhookException extends InvalidArgumentException implements PayPossibleException {}
