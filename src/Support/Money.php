<?php

declare(strict_types=1);

namespace PayPossible\Support;

use InvalidArgumentException;
use JsonSerializable;

/**
 * An amount of money, as the API represents it: a decimal string with two
 * places and a currency, which is always USD.
 *
 * Amounts are kept as strings so no precision is lost to floating point.
 */
final readonly class Money implements JsonSerializable
{
    public const string CURRENCY = 'USD';

    private const string INPUT_PATTERN = '/^(-?)(\d+)(?:\.(\d+))?$/';

    /**
     * @param string $amount   decimal string with exactly two places, e.g. "125.50"
     * @param string $currency ISO 4217 code; always "USD"
     */
    private function __construct(
        public string $amount,
        public string $currency,
    ) {}

    /**
     * @param int|string $amount a whole number or decimal string, e.g. 1000, "125.5" or "-3.00"
     *
     * @throws InvalidArgumentException when the amount isn't a decimal number, has
     *                                  more than two significant decimal places, or
     *                                  the currency isn't USD
     */
    public static function of(int|string $amount, string $currency = self::CURRENCY): self
    {
        if ($currency !== self::CURRENCY) {
            throw new InvalidArgumentException(sprintf(
                'Unsupported currency "%s"; the PayPossible API only supports %s.',
                $currency,
                self::CURRENCY,
            ));
        }

        $text = (string) $amount;
        if (preg_match(self::INPUT_PATTERN, $text, $parts) !== 1) {
            throw new InvalidArgumentException(sprintf(
                'Invalid money amount "%s": expected a decimal number such as "125.50".',
                $text,
            ));
        }

        $sign = $parts[1];
        $whole = ltrim($parts[2], '0');
        $whole = $whole === '' ? '0' : $whole;
        $fraction = rtrim($parts[3] ?? '', '0');

        if (strlen($fraction) > 2) {
            throw new InvalidArgumentException(sprintf(
                'Invalid money amount "%s": at most two decimal places are allowed.',
                $text,
            ));
        }

        $fraction = str_pad($fraction, 2, '0');
        if ($whole === '0' && $fraction === '00') {
            $sign = '';
        }

        return new self($sign . $whole . '.' . $fraction, $currency);
    }

    /**
     * Whole dollars, for fields that refuse cents (e.g. a lead's amount).
     */
    public static function dollars(int $dollars): self
    {
        return self::of($dollars);
    }

    /**
     * Builds Money from the API's `{"amount": "125.50", "currency": "USD"}` shape.
     *
     * @param array<mixed> $data
     *
     * @throws InvalidArgumentException when the data isn't a valid money object
     */
    public static function fromArray(array $data): self
    {
        $amount = $data['amount'] ?? null;
        $currency = $data['currency'] ?? self::CURRENCY;

        if (!is_string($amount) && !is_int($amount)) {
            throw new InvalidArgumentException('Invalid money object: "amount" must be a decimal string.');
        }
        if (!is_string($currency)) {
            throw new InvalidArgumentException('Invalid money object: "currency" must be a string.');
        }

        return self::of($amount, $currency);
    }

    public function isWholeDollars(): bool
    {
        return str_ends_with($this->amount, '.00');
    }

    public function isNegative(): bool
    {
        return str_starts_with($this->amount, '-');
    }

    public function equals(self $other): bool
    {
        return $this->amount === $other->amount && $this->currency === $other->currency;
    }

    public function __toString(): string
    {
        return $this->amount;
    }

    /**
     * @return array{amount: string, currency: string}
     */
    public function jsonSerialize(): array
    {
        return ['amount' => $this->amount, 'currency' => $this->currency];
    }
}
