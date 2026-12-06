<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 415: the request body wasn't declared as JSON.
 */
final class UnsupportedMediaTypeException extends ApiException {}
