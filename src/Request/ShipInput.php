<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use DateTimeInterface;
use JsonSerializable;
use PayPossible\Support\Omit;

/**
 * Install details, when the lender needs them to fund the order.
 */
final readonly class ShipInput implements JsonSerializable
{
    /**
     * @param DateTimeInterface|string|null|Omit $serviceDate The day the job was completed; not in the future. Defaults to today when `parts` are sent.
     * @param list<PartInput>|null|Omit $parts Model and serial of each installed unit, replacing any sent before. Required when the lender needs them.
     */
    public function __construct(
        public DateTimeInterface|string|Omit|null $serviceDate = Omit::Value,
        public array|Omit|null $parts = Omit::Value,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'service_date' => $this->serviceDate instanceof DateTimeInterface ? $this->serviceDate->format('Y-m-d') : $this->serviceDate,
            'parts' => $this->parts,
        ];
    }
}
