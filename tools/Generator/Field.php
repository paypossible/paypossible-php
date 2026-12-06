<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

/**
 * One property of a generated class: how it is typed, documented, read from
 * a response and written to a request.
 */
final readonly class Field
{
    /**
     * @param string       $name        PHP property name (camelCase)
     * @param string       $key         JSON key on the wire
     * @param string       $type        native PHP type, with fully qualified class names
     * @param ?string      $docType     PHPDoc type when it says more than the native type (short class names)
     * @param ?string      $default     PHP code for the default value; null for none
     * @param string       $hydrate     expression reading the field from `$data` (models)
     * @param string       $serialize   expression writing the field (requests and queries)
     * @param list<string> $uses        classes the expressions and doc type refer to
     */
    public function __construct(
        public string $name,
        public string $key,
        public string $type,
        public ?string $docType,
        public string $description,
        public ?string $default,
        public string $hydrate,
        public string $serialize,
        public array $uses,
    ) {}
}
