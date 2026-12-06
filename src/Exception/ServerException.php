<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 5xx: an unexpected failure on the API side. Retrying may succeed.
 */
final class ServerException extends ApiException {}
