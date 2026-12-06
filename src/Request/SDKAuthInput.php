<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * What the lender's SDK reported on authentication.
 */
final readonly class SDKAuthInput implements JsonSerializable
{
    /**
     * @param mixed $data The SDK's data, as it gave it (may be null).
     * @param mixed $status The SDK's status, as it gave it; not null.
     */
    public function __construct(
        public mixed $data,
        public mixed $status,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'data' => $this->data,
            'status' => $this->status,
        ];
    }
}
