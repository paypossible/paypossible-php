<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Enum\OfferDocumentType;
use PayPossible\Support\Hydrator;

/**
 * A disclosure or agreement for the offer.
 */
final readonly class OfferDocument
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['type', 'title', 'text', 'link'];

    /**
     * @param OfferDocumentType|string $type Kind of document.
     * @param string $title Display title.
     * @param ?string $text The document's text, if inline.
     * @param ?string $link Link to the document, if hosted.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public OfferDocumentType|string $type,
        public string $title,
        public ?string $text,
        public ?string $link,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: Hydrator::enum($data, 'type', 'OfferDocument', OfferDocumentType::class),
            title: Hydrator::string($data, 'title', 'OfferDocument'),
            text: Hydrator::nullableString($data, 'text', 'OfferDocument'),
            link: Hydrator::nullableString($data, 'link', 'OfferDocument'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
