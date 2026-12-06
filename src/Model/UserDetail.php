<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Support\Hydrator;

/**
 * A user account.
 */
final readonly class UserDetail
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'username', 'email', 'first_name', 'last_name', 'date_joined', 'settings'];

    /**
     * @param string $id The user's identifier, which is their username.
     * @param string $username Login name.
     * @param string $email Primary email address.
     * @param string $firstName Given name.
     * @param string $lastName Family name.
     * @param DateTimeImmutable $dateJoined When the account was created.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public string $username,
        public string $email,
        public string $firstName,
        public string $lastName,
        public DateTimeImmutable $dateJoined,
        public UserSettings $settings,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'UserDetail'),
            username: Hydrator::string($data, 'username', 'UserDetail'),
            email: Hydrator::string($data, 'email', 'UserDetail'),
            firstName: Hydrator::string($data, 'first_name', 'UserDetail'),
            lastName: Hydrator::string($data, 'last_name', 'UserDetail'),
            dateJoined: Hydrator::dateTime($data, 'date_joined', 'UserDetail'),
            settings: Hydrator::object($data, 'settings', 'UserDetail', UserSettings::fromArray(...)),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
