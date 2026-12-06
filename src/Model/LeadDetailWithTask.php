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
use PayPossible\Support\Redact;

/**
 * An application for financing, with the applicant's details. With the background task this action queued.
 */
final readonly class LeadDetailWithTask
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
        'personal',
        'address',
        'employment',
        'income',
        'mortgage',
        'bank_account',
        'agree',
        'entry_point',
        'callback_url',
        'cancel_url',
        'redirect_url',
        'actions',
        'token',
        'app_url',
        'task_id',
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
     * @param ?Personal $personal The applicant.
     * @param ?LeadAddress $address Home address.
     * @param ?Employment $employment Employment.
     * @param ?Income $income Income.
     * @param ?Mortgage $mortgage Mortgage.
     * @param ?BankAccount $bankAccount Bank account.
     * @param ?bool $agree Whether the applicant agreed to PayPossible's terms.
     * @param ?string $entryPoint Where the application started.
     * @param ?string $callbackUrl URL that receives the `statusChanged` webhook when the lead, or one of its loans or orders, changes status.
     * @param ?string $cancelUrl Where to send an applicant who cancels.
     * @param ?string $redirectUrl Where to send the applicant when done.
     * @param LeadActions $actions What the caller may do now.
     * @param ?string $token A login token (JWT) for the applicant, while the lead is pending and the applicant is a consumer: given to staff and admins of the merchant's business, so they can send the applicant a pre-authenticated link, and to an anonymous caller in the createLead response. Null otherwise.
     * @param ?string $appUrl Link to the application, including `token` when one is given.
     * @param ?string $taskId The background task this request queued, to follow with `getTask`; null when nothing was queued. When it has finished, read the resource for the outcome.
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
        public ?Personal $personal,
        public ?LeadAddress $address,
        public ?Employment $employment,
        public ?Income $income,
        public ?Mortgage $mortgage,
        public ?BankAccount $bankAccount,
        public ?bool $agree,
        public ?string $entryPoint,
        public ?string $callbackUrl,
        public ?string $cancelUrl,
        public ?string $redirectUrl,
        public LeadActions $actions,
        public ?string $token,
        public ?string $appUrl,
        public ?string $taskId,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'LeadDetailWithTask'),
            code: Hydrator::nullableString($data, 'code', 'LeadDetailWithTask'),
            status: Hydrator::enum($data, 'status', 'LeadDetailWithTask', LeadStatus::class),
            amount: Hydrator::nullableMoney($data, 'amount', 'LeadDetailWithTask'),
            purpose: Hydrator::nullableEnum($data, 'purpose', 'LeadDetailWithTask', LoanPurpose::class),
            creditScore: Hydrator::nullableEnum($data, 'credit_score', 'LeadDetailWithTask', CreditScore::class),
            channel: Hydrator::nullableEnum($data, 'channel', 'LeadDetailWithTask', LeadChannel::class),
            isShopify: Hydrator::bool($data, 'is_shopify', 'LeadDetailWithTask'),
            merchantId: Hydrator::nullableString($data, 'merchant_id', 'LeadDetailWithTask'),
            cartId: Hydrator::nullableString($data, 'cart_id', 'LeadDetailWithTask'),
            productId: Hydrator::nullableString($data, 'product_id', 'LeadDetailWithTask'),
            customer: Hydrator::nullableObject($data, 'customer', 'LeadDetailWithTask', UserSummary::fromArray(...)),
            maxOfferAmount: Hydrator::nullableMoney($data, 'max_offer_amount', 'LeadDetailWithTask'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'LeadDetailWithTask'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'LeadDetailWithTask'),
            datePinged: Hydrator::nullableDateTime($data, 'date_pinged', 'LeadDetailWithTask'),
            personal: Hydrator::nullableObject($data, 'personal', 'LeadDetailWithTask', Personal::fromArray(...)),
            address: Hydrator::nullableObject($data, 'address', 'LeadDetailWithTask', LeadAddress::fromArray(...)),
            employment: Hydrator::nullableObject($data, 'employment', 'LeadDetailWithTask', Employment::fromArray(...)),
            income: Hydrator::nullableObject($data, 'income', 'LeadDetailWithTask', Income::fromArray(...)),
            mortgage: Hydrator::nullableObject($data, 'mortgage', 'LeadDetailWithTask', Mortgage::fromArray(...)),
            bankAccount: Hydrator::nullableObject($data, 'bank_account', 'LeadDetailWithTask', BankAccount::fromArray(...)),
            agree: Hydrator::nullableBool($data, 'agree', 'LeadDetailWithTask'),
            entryPoint: Hydrator::nullableString($data, 'entry_point', 'LeadDetailWithTask'),
            callbackUrl: Hydrator::nullableString($data, 'callback_url', 'LeadDetailWithTask'),
            cancelUrl: Hydrator::nullableString($data, 'cancel_url', 'LeadDetailWithTask'),
            redirectUrl: Hydrator::nullableString($data, 'redirect_url', 'LeadDetailWithTask'),
            actions: Hydrator::object($data, 'actions', 'LeadDetailWithTask', LeadActions::fromArray(...)),
            token: Hydrator::nullableString($data, 'token', 'LeadDetailWithTask'),
            appUrl: Hydrator::nullableString($data, 'app_url', 'LeadDetailWithTask'),
            taskId: Hydrator::nullableString($data, 'task_id', 'LeadDetailWithTask'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }

    /**
     * Hides $token, $appUrl from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'token' => Redact::value($this->token),
            'appUrl' => Redact::value($this->appUrl),
        ]);
    }
}
