<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Omit;
use PayPossible\Support\Redact;

/**
 * The card the lender should take payments from. Not stored: it is
 * passed to the lender with the application.
 */
final readonly class DebitCardInput implements JsonSerializable
{
    /**
     * @param string|null|Omit $number Card number; spaces are ignored. Must be a valid debit or credit card number, and not prepaid.
     * @param int|null|Omit $expiryMonth Expiry month, 1-12.
     * @param int|null|Omit $expiryYear Expiry year: this year or one of the next 14.
     * @param string|null|Omit $cvv The 3 or 4 digit security code.
     * @param string|null|Omit $zip The 5 digit billing ZIP code.
     * @param string|null|Omit $token A token for the card from an external tokenizer.
     */
    public function __construct(
        public string|Omit|null $number = Omit::Value,
        public int|Omit|null $expiryMonth = Omit::Value,
        public int|Omit|null $expiryYear = Omit::Value,
        public string|Omit|null $cvv = Omit::Value,
        public string|Omit|null $zip = Omit::Value,
        public string|Omit|null $token = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'number' => $this->number,
            'expiry_month' => $this->expiryMonth,
            'expiry_year' => $this->expiryYear,
            'cvv' => $this->cvv,
            'zip' => $this->zip,
            'token' => $this->token,
        ];
    }

    /**
     * Hides $number, $cvv, $token from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'number' => Redact::value($this->number),
            'cvv' => Redact::value($this->cvv),
            'token' => Redact::value($this->token),
        ]);
    }
}
