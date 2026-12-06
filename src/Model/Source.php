<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use DateTimeImmutable;
use PayPossible\Enum\FundingSourceBankAccountType;
use PayPossible\Enum\FundingSourceStatus;
use PayPossible\Enum\FundingSourceType;
use PayPossible\Support\Hydrator;

/**
 * A bank account funds are paid into or out of. Account and routing
 * numbers are never returned.
 */
final readonly class Source
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = [
        'id',
        'status',
        'type',
        'bank_account_type',
        'name',
        'bank_name',
        'date_created',
        'date_updated',
    ];

    /**
     * @param string $id Funding source identifier.
     * @param FundingSourceStatus|string $status Verification status.
     * @param FundingSourceType|string $type The kind of funding source.
     * @param FundingSourceBankAccountType|string|null $bankAccountType Checking or savings.
     * @param string $name Account nickname.
     * @param string $bankName The bank's name.
     * @param DateTimeImmutable $dateCreated When the source was added.
     * @param DateTimeImmutable $dateUpdated When the source last changed.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $id,
        public FundingSourceStatus|string $status,
        public FundingSourceType|string $type,
        public FundingSourceBankAccountType|string|null $bankAccountType,
        public string $name,
        public string $bankName,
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
            id: Hydrator::string($data, 'id', 'Source'),
            status: Hydrator::enum($data, 'status', 'Source', FundingSourceStatus::class),
            type: Hydrator::enum($data, 'type', 'Source', FundingSourceType::class),
            bankAccountType: Hydrator::nullableEnum($data, 'bank_account_type', 'Source', FundingSourceBankAccountType::class),
            name: Hydrator::string($data, 'name', 'Source'),
            bankName: Hydrator::string($data, 'bank_name', 'Source'),
            dateCreated: Hydrator::dateTime($data, 'date_created', 'Source'),
            dateUpdated: Hydrator::dateTime($data, 'date_updated', 'Source'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }
}
