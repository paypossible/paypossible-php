<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * An email address.
 */
final readonly class Email
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'user', 'email', 'verified', 'primary'];

    /**
     * @param string $id The address itself, which identifies it.
     * @param UserSummary $user The user the address belongs to.
     * @param string $email The email address.
     * @param bool $verified Whether the user has confirmed it.
     * @param bool $primary Whether this is the user's primary address.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public UserSummary $user,
        public string $email,
        public bool $verified,
        public bool $primary,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Email'),
            user: Hydrator::object($data, 'user', 'Email', UserSummary::fromArray(...)),
            email: Hydrator::string($data, 'email', 'Email'),
            verified: Hydrator::bool($data, 'verified', 'Email'),
            primary: Hydrator::bool($data, 'primary', 'Email'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
