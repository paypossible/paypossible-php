<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Money;
use PayPossible\Support\Omit;

/**
 * An amount to estimate payments for.
 */
final readonly class AsLowAsInput implements JsonSerializable
{
    /**
     * @param Money|int|string $amount Purchase amount.
     * @param string|null|Omit $financingUrl Where the estimate's "apply" link should point, if not the default.
     */
    public function __construct(
        public Money|int|string $amount,
        public string|Omit|null $financingUrl = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'amount' => $this->amount,
            'financing_url' => $this->financingUrl,
        ];
    }
}
