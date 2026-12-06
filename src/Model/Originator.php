<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * A lender.
 */
final readonly class Originator
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['key', 'name', 'description', 'disclaimer', 'image', 'email', 'phone', 'website'];

    /**
     * @param string $key Stable identifier, e.g. `acme`.
     * @param string $name Display name.
     * @param ?string $description About the lender.
     * @param ?string $disclaimer Legal disclaimer to show with offers.
     * @param ?string $image Logo URL.
     * @param ?string $email Contact email address.
     * @param ?string $phone Contact phone number, E.164.
     * @param ?string $website Website.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $key,
        public string $name,
        public ?string $description,
        public ?string $disclaimer,
        public ?string $image,
        public ?string $email,
        public ?string $phone,
        public ?string $website,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            key: Hydrator::string($data, 'key', 'Originator'),
            name: Hydrator::string($data, 'name', 'Originator'),
            description: Hydrator::nullableString($data, 'description', 'Originator'),
            disclaimer: Hydrator::nullableString($data, 'disclaimer', 'Originator'),
            image: Hydrator::nullableString($data, 'image', 'Originator'),
            email: Hydrator::nullableString($data, 'email', 'Originator'),
            phone: Hydrator::nullableString($data, 'phone', 'Originator'),
            website: Hydrator::nullableString($data, 'website', 'Originator'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
