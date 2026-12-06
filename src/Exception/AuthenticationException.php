<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 401: credentials are missing (`not_authenticated`) or were rejected (`authentication_failed`), e.g. an expired JWT.
 */
final class AuthenticationException extends ApiException {}
