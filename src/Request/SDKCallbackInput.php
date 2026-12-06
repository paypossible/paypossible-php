<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * What the lender's SDK reported when the customer finished.
 */
final readonly class SDKCallbackInput implements JsonSerializable
{
    /**
     * @param mixed $data The SDK's data, as it gave it (may be null).
     * @param mixed $status The SDK's status, as it gave it (may be null).
     * @param ?string $token The SDK's confirmation token. Required key: send `null` if the SDK gave none; an empty string is rejected.
     */
    public function __construct(
        public mixed $data,
        public mixed $status,
        public ?string $token,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'data' => $this->data,
            'status' => $this->status,
            'token' => $this->token,
        ];
    }
}
