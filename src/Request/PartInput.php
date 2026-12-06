<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Request;

use JsonSerializable;

/**
 * An installed unit.
 */
final readonly class PartInput implements JsonSerializable
{
    /**
     * @param string $model Model number.
     * @param string $serial Serial number.
     */
    public function __construct(
        public string $model,
        public string $serial,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return [
            'model' => $this->model,
            'serial' => $this->serial,
        ];
    }
}
