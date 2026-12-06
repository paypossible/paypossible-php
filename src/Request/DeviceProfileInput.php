<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;
use PayPossible\Enum\FraudCheckProvider;

/**
 * A device fingerprinting session, for the lenders' fraud checks.
 */
final readonly class DeviceProfileInput implements JsonSerializable
{
    /**
     * @param FraudCheckProvider|string $provider The fingerprinting service.
     * @param string $sessionId The service's session identifier.
     */
    public function __construct(
        public FraudCheckProvider|string $provider,
        public string $sessionId,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'provider' => $this->provider,
            'session_id' => $this->sessionId,
        ];
    }
}
