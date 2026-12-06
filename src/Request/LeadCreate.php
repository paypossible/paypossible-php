<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\CreditScore;
use PayPossible\Enum\LeadChannel;
use PayPossible\Enum\LoanPurpose;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;

/**
 * A new application. Give the merchant by `merchant_id` or `merchant_code`.
 */
final readonly class LeadCreate implements JsonSerializable
{
    /**
     * @param NewPersonalInput $personal The applicant: names and email are required.
     * @param string|null|Omit $merchantId The merchant (its `id`). Business and ISO accounts may only use their own businesses' merchants.
     * @param string|null|Omit $merchantCode Or the merchant's public `code`, instead of `merchant_id`.
     * @param string|null|Omit $cartId The cart being financed. Sets `amount` to its total, rounded up. A cart already used by a lead the caller can't see is invalid.
     * @param string|null|Omit $productId A product of the merchant's business being financed. Sets `amount` (price × quantity, rounded up) and `purpose`. Ignored when `cart_id` is given.
     * @param Money|int|string|null|Omit $amount Amount requested, in whole dollars from 0 to 100,000. Ignored when the lead has a cart or product, which determine it.
     * @param LoanPurpose|string|null|Omit $purpose What the financing is for. Ignored when the lead has a product.
     * @param CreditScore|string|null|Omit $creditScore Self-reported credit band.
     * @param bool|Omit $agree The applicant agrees to PayPossible's terms.
     * @param LeadChannel|string|null|Omit $channel E-commerce platform the application came from.
     * @param string|null|Omit $ipAddress The applicant's IP address, for integrations that submit on their behalf. Ignored for anonymous callers, whose request address is used.
     * @param string|null|Omit $callbackUrl URL that receives the `statusChanged` webhook when the lead, or one of its loans or orders, changes status.
     * @param string|null|Omit $cancelUrl Where to send an applicant who cancels.
     * @param string|null|Omit $redirectUrl Where to send the applicant when they are done.
     * @param string|null|Omit $entryPoint Where the application started.
     * @param AddressInput|null|Omit $address Home address.
     * @param EmploymentInput|null|Omit $employment Employment.
     * @param IncomeInput|null|Omit $income Income.
     * @param MortgageInput|null|Omit $mortgage Mortgage.
     * @param BankAccountInput|null|Omit $bankAccount Bank account.
     * @param list<DeviceProfileInput>|null|Omit $deviceProfiles Device fingerprinting sessions, at most one per provider; a provider's earlier session is replaced.
     * @param bool|Omit $verifyEmail Send the new applicant account an email address confirmation (never for merchants set not to contact customers).
     */
    public function __construct(
        public NewPersonalInput $personal,
        public string|Omit|null $merchantId = Omit::Value,
        public string|Omit|null $merchantCode = Omit::Value,
        public string|Omit|null $cartId = Omit::Value,
        public string|Omit|null $productId = Omit::Value,
        public Money|int|string|Omit|null $amount = Omit::Value,
        public LoanPurpose|string|Omit|null $purpose = Omit::Value,
        public CreditScore|string|Omit|null $creditScore = Omit::Value,
        public bool|Omit $agree = Omit::Value,
        public LeadChannel|string|Omit|null $channel = Omit::Value,
        public string|Omit|null $ipAddress = Omit::Value,
        public string|Omit|null $callbackUrl = Omit::Value,
        public string|Omit|null $cancelUrl = Omit::Value,
        public string|Omit|null $redirectUrl = Omit::Value,
        public string|Omit|null $entryPoint = Omit::Value,
        public AddressInput|Omit|null $address = Omit::Value,
        public EmploymentInput|Omit|null $employment = Omit::Value,
        public IncomeInput|Omit|null $income = Omit::Value,
        public MortgageInput|Omit|null $mortgage = Omit::Value,
        public BankAccountInput|Omit|null $bankAccount = Omit::Value,
        public array|Omit|null $deviceProfiles = Omit::Value,
        public bool|Omit $verifyEmail = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'personal' => $this->personal,
            'merchant_id' => $this->merchantId,
            'merchant_code' => $this->merchantCode,
            'cart_id' => $this->cartId,
            'product_id' => $this->productId,
            'amount' => $this->amount,
            'purpose' => $this->purpose,
            'credit_score' => $this->creditScore,
            'agree' => $this->agree,
            'channel' => $this->channel,
            'ip_address' => $this->ipAddress,
            'callback_url' => $this->callbackUrl,
            'cancel_url' => $this->cancelUrl,
            'redirect_url' => $this->redirectUrl,
            'entry_point' => $this->entryPoint,
            'address' => $this->address,
            'employment' => $this->employment,
            'income' => $this->income,
            'mortgage' => $this->mortgage,
            'bank_account' => $this->bankAccount,
            'device_profiles' => $this->deviceProfiles,
            'verify_email' => $this->verifyEmail,
        ];
    }
}
