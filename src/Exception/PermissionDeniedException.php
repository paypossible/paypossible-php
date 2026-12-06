<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 403: authenticated, but not allowed (`permission_denied`, `csrf_failed`, or a subclass for a more specific code).
 */
class PermissionDeniedException extends ApiException {}
