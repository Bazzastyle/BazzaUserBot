<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * currencyRate attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/currencyRate.html
 *
 * @param string $currency
 * @param float $rate
 */
final readonly class CurrencyRate implements \Bazzastyle\BazzaUserBot\Tl\Type\CurrencyRate
{
    use ConstructorTrait;

    public const TL = 'currencyRate';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $currency,
        public float $rate,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            currency: (string) ($data['currency'] ?? ''),
            rate: (float) ($data['rate'] ?? 0),
        );
    }
}
