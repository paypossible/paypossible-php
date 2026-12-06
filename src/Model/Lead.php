<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\CreditScore;
use PayPossible\Enum\LeadChannel;
use PayPossible\Enum\LeadStatus;
use PayPossible\Enum\LoanPurpose;
use PayPossible\Support\Hydrator;
use PayPossible\Support\Money;

/**
 * An application for financing at a merchant.
 */
final readonly class Lead
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'code',
        'status',
        'amount',
        'purpose',
        'credit_score',
        'channel',
        'is_shopify',
        'merchant_id',
        'cart_id',
        'product_id',
        'customer',
        'max_offer_amount',
        'date_created',
        'date_updated',
        'date_pinged',
    ];

    /**
     * @param string $id Lead identifier.
     * @param ?string $code Short reference code.
     * @param LeadStatus|string $status Where the application is.
     * @param ?Money $amount Amount requested (whole dollars).
     * @param LoanPurpose|string|null $purpose What the financing is for.
     * @param CreditScore|string|null $creditScore Self-reported credit band.
     * @param LeadChannel|string|null $channel E-commerce platform, if any.
     * @param bool $isShopify Whether it came from Shopify checkout.
     * @param ?string $merchantId The merchant applied at.
     * @param ?string $cartId The cart being financed, if any.
     * @param ?string $productId The product being financed, if any.
     * @param ?UserSummary $customer The applicant's account.
     * @param ?Money $maxOfferAmount Largest amount offered so far (whole dollars).
     * @param DateTimeImmutable $dateCreated When the application was created.
     * @param DateTimeImmutable $dateUpdated When it last changed.
     * @param ?DateTimeImmutable $datePinged When lenders were last asked.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public ?string $code,
        public LeadStatus|string $status,
        public ?Money $amount,
        public LoanPurpose|string|null $purpose,
        public CreditScore|string|null $creditScore,
        public LeadChannel|string|null $channel,
        public bool $isShopify,
        public ?string $merchantId,
        public ?string $cartId,
        public ?string $productId,
        public ?UserSummary $customer,
        public ?Money $maxOfferAmount,
        public DateTimeImmutable $dateCreated,
        public DateTimeImmutable $dateUpdated,
        public ?DateTimeImmutable $datePinged,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'Lead'),
            code: Hydrator::nullableString($data, 'code', 'Lead'),
            status: Hydrator::enum($data, 'status', 'Lead', LeadStatus::class),
            amount: Hydrator::nullableMoney($data, 'amount', 'Lead'),
            purpose: Hydrator::nullableEnum($data, 'purpose', 'Lead', LoanPurpose::class),
            creditScore: Hydrator::nullableEnum($data, 'credit_score', 'Lead', CreditScore::class),
            channel: Hydrator::nullableEnum($data, 'channel', 'Lead', LeadChannel::class),
            isShopify: Hydrator::bool($data, 'is_shopify', 'Lead'),
            merchantId: Hydrator::nullableString($data, 'merchant_id', 'Lead'),
            cartId: Hydrator::nullableString($data, 'cart_id', 'Lead'),
            productId: Hydrator::nullableString($data, 'product_id', 'Lead'),
            customer: Hydrator::nullableObject($data, 'customer', 'Lead', UserSummary::fromArray(...)),
            maxOfferAmount: Hydrator::nullableMoney($data, 'max_offer_amount', 'Lead'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Lead'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Lead'),
            datePinged: Hydrator::nullableDateTime($data, 'date_pinged', 'Lead'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
