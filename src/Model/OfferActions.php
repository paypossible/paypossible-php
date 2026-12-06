<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;

/**
 * What the caller may do with the offer now.
 */
final readonly class OfferActions
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['apply', 'sdk_auth', 'sdk_callback', 'sdk_params', 'send_otp', 'validate_otp'];

    /**
     * @param bool $apply Apply for the offer.
     * @param bool $sdkAuth Authorise through the lender's SDK.
     * @param bool $sdkCallback Report the lender SDK's result.
     * @param bool $sdkParams Get parameters for the lender's SDK.
     * @param bool $sendOtp Send the applicant a lender passcode.
     * @param bool $validateOtp Check the lender passcode.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public bool $apply,
        public bool $sdkAuth,
        public bool $sdkCallback,
        public bool $sdkParams,
        public bool $sendOtp,
        public bool $validateOtp,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            apply: Hydrator::bool($data, 'apply', 'OfferActions'),
            sdkAuth: Hydrator::bool($data, 'sdk_auth', 'OfferActions'),
            sdkCallback: Hydrator::bool($data, 'sdk_callback', 'OfferActions'),
            sdkParams: Hydrator::bool($data, 'sdk_params', 'OfferActions'),
            sendOtp: Hydrator::bool($data, 'send_otp', 'OfferActions'),
            validateOtp: Hydrator::bool($data, 'validate_otp', 'OfferActions'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
