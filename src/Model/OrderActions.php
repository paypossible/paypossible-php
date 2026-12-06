<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * What the caller may do with the order now.
 */
final readonly class OrderActions
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'approve',
        'cancel',
        'pay',
        'refund',
        'send',
        'ship',
        'sdk_callback',
        'sdk_params',
        'update',
        'delete',
    ];

    /**
     * @param bool $approve Approve the order (the customer).
     * @param bool $cancel Cancel it.
     * @param bool $pay Pay the merchant.
     * @param bool $refund Refund it.
     * @param bool $send Send it to the customer to approve.
     * @param bool $ship Mark it shipped.
     * @param bool $sdkCallback Report the lender SDK's result.
     * @param bool $sdkParams Get parameters for the lender's SDK.
     * @param bool $update Change the order.
     * @param bool $delete Delete the order.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public bool $approve,
        public bool $cancel,
        public bool $pay,
        public bool $refund,
        public bool $send,
        public bool $ship,
        public bool $sdkCallback,
        public bool $sdkParams,
        public bool $update,
        public bool $delete,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            approve: Hydrator::bool($data, 'approve', 'OrderActions'),
            cancel: Hydrator::bool($data, 'cancel', 'OrderActions'),
            pay: Hydrator::bool($data, 'pay', 'OrderActions'),
            refund: Hydrator::bool($data, 'refund', 'OrderActions'),
            send: Hydrator::bool($data, 'send', 'OrderActions'),
            ship: Hydrator::bool($data, 'ship', 'OrderActions'),
            sdkCallback: Hydrator::bool($data, 'sdk_callback', 'OrderActions'),
            sdkParams: Hydrator::bool($data, 'sdk_params', 'OrderActions'),
            update: Hydrator::bool($data, 'update', 'OrderActions'),
            delete: Hydrator::bool($data, 'delete', 'OrderActions'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
