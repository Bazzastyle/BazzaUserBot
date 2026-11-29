<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.currencyRates attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.currencyRates.html
 *
 * @param list<Type\CurrencyRate> $rates
 */
final readonly class CurrencyRates implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\CurrencyRates
{
    use ConstructorTrait;

    public const TL = 'payments.currencyRates';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $rates,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rates: Hydrator::list($data['rates'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\CurrencyRate::class),
        );
    }
}
