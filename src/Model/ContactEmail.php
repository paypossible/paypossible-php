<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * A business or merchant's email address.
 */
final readonly class ContactEmail
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['email', 'verified'];

    /**
     * @param string $email The email address.
     * @param bool $verified Whether it has been confirmed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $email,
        public bool $verified,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: Hydrator::string($data, 'email', 'ContactEmail'),
            verified: Hydrator::bool($data, 'verified', 'ContactEmail'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
