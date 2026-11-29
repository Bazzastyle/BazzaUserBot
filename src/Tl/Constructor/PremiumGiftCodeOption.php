<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a giveaway/gift option.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/premiumGiftCodeOption.html
 *
 * @param int $users Number of users which will be able to activate the gift codes.
 * @param int $months Duration in months of each gifted [Telegram
 *     Premium](https://core.telegram.org/api/premium) subscription.
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param string|null $store_product Identifier of the store product associated with the option,
 *     official apps only.
 * @param int|null $store_quantity Number of times the store product must be paid
 */
final readonly class PremiumGiftCodeOption implements \Bazzastyle\BazzaUserBot\Tl\Type\PremiumGiftCodeOption
{
    use ConstructorTrait;

    public const TL = 'premiumGiftCodeOption';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $users,
        public int $months,
        public string $currency,
        public int $amount,
        public ?string $store_product = null,
        public ?int $store_quantity = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            users: (int) ($data['users'] ?? 0),
            months: (int) ($data['months'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            store_product: isset($data['store_product']) ? (string) $data['store_product'] : null,
            store_quantity: isset($data['store_quantity']) ? (int) $data['store_quantity'] : null,
        );
    }
}
