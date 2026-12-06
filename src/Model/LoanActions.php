<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * What the caller may do with the loan now.
 */
final readonly class LoanActions
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['refresh', 'create_order', 'sdk_callback', 'sdk_params'];

    /**
     * @param bool $refresh Fetch the latest status from the lender.
     * @param bool $createOrder Start an order against the loan.
     * @param bool $sdkCallback Report the lender SDK's result.
     * @param bool $sdkParams Get parameters for the lender's SDK.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public bool $refresh,
        public bool $createOrder,
        public bool $sdkCallback,
        public bool $sdkParams,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            refresh: Hydrator::bool($data, 'refresh', 'LoanActions'),
            createOrder: Hydrator::bool($data, 'create_order', 'LoanActions'),
            sdkCallback: Hydrator::bool($data, 'sdk_callback', 'LoanActions'),
            sdkParams: Hydrator::bool($data, 'sdk_params', 'LoanActions'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
