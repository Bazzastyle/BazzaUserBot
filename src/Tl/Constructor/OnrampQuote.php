<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * onrampQuote attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/onrampQuote.html
 *
 * @param string $base_currency
 * @param string $base_amount
 * @param string $crypto_currency
 * @param string $crypto_amount
 * @param string $crypto_price
 * @param string $fee_amount
 * @param string $extra_fee_amount
 * @param string $network_fee_amount
 * @param string $total_amount
 * @param string $payment_method
 * @param int $expires_date
 */
final readonly class OnrampQuote implements \Bazzastyle\BazzaUserBot\Tl\Type\OnrampQuote
{
    use ConstructorTrait;

    public const TL = 'onrampQuote';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $base_currency,
        public string $base_amount,
        public string $crypto_currency,
        public string $crypto_amount,
        public string $crypto_price,
        public string $fee_amount,
        public string $extra_fee_amount,
        public string $network_fee_amount,
        public string $total_amount,
        public string $payment_method,
        public int $expires_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            base_currency: (string) ($data['base_currency'] ?? ''),
            base_amount: (string) ($data['base_amount'] ?? ''),
            crypto_currency: (string) ($data['crypto_currency'] ?? ''),
            crypto_amount: (string) ($data['crypto_amount'] ?? ''),
            crypto_price: (string) ($data['crypto_price'] ?? ''),
            fee_amount: (string) ($data['fee_amount'] ?? ''),
            extra_fee_amount: (string) ($data['extra_fee_amount'] ?? ''),
            network_fee_amount: (string) ($data['network_fee_amount'] ?? ''),
            total_amount: (string) ($data['total_amount'] ?? ''),
            payment_method: (string) ($data['payment_method'] ?? ''),
            expires_date: (int) ($data['expires_date'] ?? 0),
        );
    }
}
