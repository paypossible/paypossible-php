<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * A member of a business.
 */
final readonly class BusinessUser
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['user', 'is_admin', 'is_owner'];

    /**
     * @param UserSummary $user The member.
     * @param bool $isAdmin Whether they administer the business.
     * @param bool $isOwner Whether they own the business account.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public UserSummary $user,
        public bool $isAdmin,
        public bool $isOwner,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            user: Hydrator::object($data, 'user', 'BusinessUser', UserSummary::fromArray(...)),
            isAdmin: Hydrator::bool($data, 'is_admin', 'BusinessUser'),
            isOwner: Hydrator::bool($data, 'is_owner', 'BusinessUser'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
