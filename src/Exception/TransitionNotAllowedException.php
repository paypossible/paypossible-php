<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 403 `transition_not_allowed`: the action isn't available for the object's current state or the caller's role.
 */
final class TransitionNotAllowedException extends PermissionDeniedException {}
