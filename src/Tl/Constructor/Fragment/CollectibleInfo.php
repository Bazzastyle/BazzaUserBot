<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Fragment;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a fragment collectible.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/fragment.collectibleInfo.html
 *
 * @param int $purchase_date Purchase date (unixtime)
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code for `amount`
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param string $crypto_currency Cryptocurrency name.
 * @param int $crypto_amount Price, in the smallest units of the cryptocurrency.
 * @param string $url [Fragment](https://fragment.com) URL with more info about the collectible
 */
final readonly class CollectibleInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Fragment\CollectibleInfo
{
    use ConstructorTrait;

    public const TL = 'fragment.collectibleInfo';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $purchase_date,
        public string $currency,
        public int $amount,
        public string $crypto_currency,
        public int $crypto_amount,
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            purchase_date: (int) ($data['purchase_date'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            crypto_currency: (string) ($data['crypto_currency'] ?? ''),
            crypto_amount: (int) ($data['crypto_amount'] ?? 0),
            url: (string) ($data['url'] ?? ''),
        );
    }
}
