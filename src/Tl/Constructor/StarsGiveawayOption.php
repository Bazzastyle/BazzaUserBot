<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a Telegram Star giveaway option.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsGiveawayOption.html
 *
 * @param int $stars The number of Telegram Stars that will be distributed among winners
 * @param int $yearly_boosts Number of times the chat will be boosted for one year if the
 *     [inputStorePaymentStarsGiveaway](https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentStarsGiveaway.html).`boost_peer`
 *     flag is populated
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param list<Type\StarsGiveawayWinnersOption> $winners Allowed options for the number of giveaway
 *     winners.
 * @param bool $extended If set, this option must only be shown in the full list of giveaway options
 *     (i.e. they must be added to the list only when the user clicks on the
 *     expand button).
 * @param bool $default If set, this option must be pre-selected by default in the option list.
 * @param string|null $store_product Identifier of the store product associated with the option,
 *     official apps only.
 */
final readonly class StarsGiveawayOption implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsGiveawayOption
{
    use ConstructorTrait;

    public const TL = 'starsGiveawayOption';
    public const FLAG_TRUE = ['extended', 'default'];

    public function __construct(
        public int $stars,
        public int $yearly_boosts,
        public string $currency,
        public int $amount,
        public array $winners,
        public bool $extended = false,
        public bool $default = false,
        public ?string $store_product = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: (int) ($data['stars'] ?? 0),
            yearly_boosts: (int) ($data['yearly_boosts'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            winners: Hydrator::list($data['winners'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarsGiveawayWinnersOption::class),
            extended: (bool) ($data['extended'] ?? false),
            default: (bool) ($data['default'] ?? false),
            store_product: isset($data['store_product']) ? (string) $data['store_product'] : null,
        );
    }
}
