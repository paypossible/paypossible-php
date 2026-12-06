<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Omit;

/**
 * The offer the customer chose, when there is a choice.
 */
final readonly class ApproveInput implements JsonSerializable
{
    /**
     * @param string|null|Omit $offerId One of the order's offers (`listOffers?order=`). Required for lenders that verify a one-time passcode, where it must be `otp_valid`.
     */
    public function __construct(
        public string|Omit|null $offerId = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'offer_id' => $this->offerId,
        ];
    }
}
