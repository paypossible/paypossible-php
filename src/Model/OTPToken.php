<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible\Model;

use PayPossible\Support\Hydrator;
use PayPossible\Support\Redact;

/**
 * Credentials issued for a verified passcode.
 */
final readonly class OTPToken
{
    /** @var list<string> the JSON keys this model reads */
    private const array FIELDS = ['token'];

    /**
     * @param string $token A JWT for the passcode's user. Send it as `Authorization: JWT <token>`.
     * @param array<mixed> $extra JSON fields this SDK version doesn't know
     */
    public function __construct(
        public string $token,
        public array $extra = [],
    ) {}

    /**
     * @param array<mixed> $data the decoded JSON object
     */
    public static function fromArray(array $data): self
    {
        return new self(
            token: Hydrator::string($data, 'token', 'OTPToken'),
            extra: Hydrator::extra($data, self::FIELDS),
        );
    }

    /**
     * Hides $token from var_dump(), print_r() and debuggers.
     *
     * @return array<mixed>
     */
    public function __debugInfo(): array
    {
        return array_replace(get_object_vars($this), [
            'token' => Redact::value($this->token),
        ]);
    }
}
