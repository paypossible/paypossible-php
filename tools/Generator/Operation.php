<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

/**
 * One API operation, as the generator needs it.
 */
final readonly class Operation
{
    /**
     * @param list<string>                      $pathParams
     * @param list<array<mixed>>        $queryParams parameter objects
     * @param array<int, array<mixed>|null> $responses   2xx status → body schema (null when there is no body)
     * @param array<int, array{codes: list<string>, fieldErrors: bool}> $errors 4xx/5xx status → the `ErrorResponse` codes
     *                                                                    it documents, and whether it can be field errors
     */
    public function __construct(
        public string $id,
        public string $tag,
        public string $method,
        public string $path,
        public string $summary,
        public string $description,
        public bool $deprecated,
        public array $pathParams,
        public array $queryParams,
        public ?string $requestSchema,
        public array $responses,
        public array $errors = [],
    ) {}
}
