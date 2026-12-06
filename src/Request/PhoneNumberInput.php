<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * A phone number to check.
 */
final readonly class PhoneNumberInput implements JsonSerializable
{
    /**
     * @param string $number The number, in E.164 or US national format.
     */
    public function __construct(
        public string $number,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'number' => $this->number,
        ];
    }
}
