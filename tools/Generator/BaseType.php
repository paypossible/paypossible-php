<?php

declare(strict_types=1);

namespace PayPossible\Tools\Generator;

/**
 * A schema's PHP type before nullability and omission are added.
 */
final readonly class BaseType
{
    /**
     * @param list<string>      $native    native type parts, fully qualified
     * @param list<string>|null $doc       PHPDoc type parts (short names) when they say more than $native
     * @param ?string           $reader    the Hydrator reader for responses (e.g. "string", "enum"); null when the
     *                                     schema can't appear in a response
     * @param ?string           $readerArg the reader's extra argument, e.g. "LeadStatus::class"
     * @param list<string>      $uses      classes to import
     * @param bool              $isDate    a calendar date, serialized as Y-m-d
     */
    public function __construct(
        public array $native,
        public ?array $doc,
        public ?string $reader,
        public ?string $readerArg = null,
        public array $uses = [],
        public bool $isDate = false,
    ) {}
}
