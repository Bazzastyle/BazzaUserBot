<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Telegram Stars topup option.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsTopupOption.html
 *
 * @param int $stars Amount of Telegram stars.
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Price of the product in the smallest units of the currency (integer, not
 *     float/double). For example, for a price of `US$ 1.45` pass `amount = 145`. See
 *     the exp parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param bool $extended If set, the option must only be shown in the full list of topup options.
 * @param string|null $store_product Identifier of the store product associated with the option,
 *     official apps only.
 */
final readonly class StarsTopupOption implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsTopupOption
{
    use ConstructorTrait;

    public const TL = 'starsTopupOption';
    public const FLAG_TRUE = ['extended'];

    public function __construct(
        public int $stars,
        public string $currency,
        public int $amount,
        public bool $extended = false,
        public ?string $store_product = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: (int) ($data['stars'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            extended: (bool) ($data['extended'] ?? false),
            store_product: isset($data['store_product']) ? (string) $data['store_product'] : null,
        );
    }
}
