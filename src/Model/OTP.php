<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\OneTimePasscodeChannel;
use PayPossible\Enum\OneTimePasscodeStatus;
use PayPossible\Support\Hydrator;

/**
 * A one-time passcode request.
 */
final readonly class OTP
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['id', 'status', 'channel', 'date_created', 'date_updated'];

    /**
     * @param string $id Passcode identifier, used to verify it.
     * @param OneTimePasscodeStatus|string $status Where the passcode is.
     * @param OneTimePasscodeChannel|string $channel How it was delivered.
     * @param DateTimeImmutable $dateCreated When it was sent.
     * @param DateTimeImmutable $dateUpdated When its status last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public OneTimePasscodeStatus|string $status,
        public OneTimePasscodeChannel|string $channel,
        public DateTimeImmutable $dateCreated,
        public DateTimeImmutable $dateUpdated,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Hydrator::string($data, 'id', 'OTP'),
            status: Hydrator::enum($data, 'status', 'OTP', OneTimePasscodeStatus::class),
            channel: Hydrator::enum($data, 'channel', 'OTP', OneTimePasscodeChannel::class),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'OTP'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'OTP'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
