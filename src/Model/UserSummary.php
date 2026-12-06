<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * Another user, as shown on records they own.
 */
final readonly class UserSummary
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'username', 'email', 'first_name', 'last_name'];

    /**
     * @param string $id The user's username.
     * @param string $username Login name.
     * @param string $email Primary email address.
     * @param string $firstName Given name.
     * @param string $lastName Family name.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $username,
        public string $email,
        public string $firstName,
        public string $lastName,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'UserSummary'),
            username: Hydrator::string($data, 'username', 'UserSummary'),
            email: Hydrator::string($data, 'email', 'UserSummary'),
            firstName: Hydrator::string($data, 'first_name', 'UserSummary'),
            lastName: Hydrator::string($data, 'last_name', 'UserSummary'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
