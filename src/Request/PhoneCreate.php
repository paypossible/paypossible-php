<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Support\Omit;

/**
 * A new phone number for the caller.
 */
final readonly class PhoneCreate implements JsonSerializable
{
    /**
     * @param string $number The number, in E.164 or US national format.
     * @param bool|Omit $primary Make it the caller's primary number, replacing the current one.
     */
    public function __construct(
        public string $number,
        public bool|Omit $primary = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'number' => $this->number,
            'primary' => $this->primary,
        ];
    }
}
