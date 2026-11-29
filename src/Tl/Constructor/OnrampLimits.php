<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * onrampLimits attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/onrampLimits.html
 *
 * @param string $base_currency
 * @param string $base_min_amount
 * @param string $base_max_amount
 * @param string $crypto_min_amount
 * @param string $crypto_max_amount
 * @param string $payment_method
 */
final readonly class OnrampLimits implements \Bazzastyle\BazzaUserBot\Tl\Type\OnrampLimits
{
    use ConstructorTrait;

    public const TL = 'onrampLimits';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $base_currency,
        public string $base_min_amount,
        public string $base_max_amount,
        public string $crypto_min_amount,
        public string $crypto_max_amount,
        public string $payment_method,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            base_currency: (string) ($data['base_currency'] ?? ''),
            base_min_amount: (string) ($data['base_min_amount'] ?? ''),
            base_max_amount: (string) ($data['base_max_amount'] ?? ''),
            crypto_min_amount: (string) ($data['crypto_min_amount'] ?? ''),
            crypto_max_amount: (string) ($data['crypto_max_amount'] ?? ''),
            payment_method: (string) ($data['payment_method'] ?? ''),
        );
    }
}
