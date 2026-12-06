<?php

declare(strict_types=1);

namespace PayPossible\Exception;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * HTTP 400 with field errors: the input was invalid.
 *
 * Read the problems from errors(), by field path (e.g. "personal.ssn" or
 * "items.2.price"), and branch on each FieldError's code, never its message.
 */
final class ValidationException extends BadRequestException
{
    public function __construct(
        RequestInterface $request,
        ResponseInterface $response,
        private readonly ValidationErrors $errors,
    ) {
        parent::__construct($request, $response, null, self::summarize($errors));
    }

    public function errors(): ValidationErrors
    {
        return $this->errors;
    }

    private static function summarize(ValidationErrors $errors): string
    {
        $parts = [];
        foreach ($errors as $path => $fieldErrors) {
            foreach ($fieldErrors as $error) {
                $parts[] = sprintf('%s: %s', $path, $error->code);
            }
        }

        return $parts === [] ? 'Invalid input.' : 'Invalid input (' . implode(', ', $parts) . ').';
    }
}
