<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 400 with a non-field error: the body wasn't valid JSON (`parse_error`), or a business rule refused the request (e.g. `loan_declined`, `loan_locked`).
 */
class BadRequestException extends ApiException {}
