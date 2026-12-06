<?php

declare(strict_types=1);

namespace PayPossible\Exception;

/**
 * HTTP 404: no such path, or no object with that ID that the caller can see.
 */
final class NotFoundException extends ApiException {}
