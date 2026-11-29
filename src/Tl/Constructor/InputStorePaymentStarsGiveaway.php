<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to pay for a star giveaway, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStorePaymentStarsGiveaway.html
 *
 * @param int $stars Total number of Telegram Stars being given away (each user will receive
 *     `stars/users` stars).
 * @param Type\InputPeer $boost_peer The channel/supergroup starting the giveaway, that the user
 *     must join to participate, that will receive the giveaway
 *     [boosts](https://core.telegram.org/api/boost); see [here
 *     »](https://core.telegram.org/api/giveaways) for more info on
 *     giveaways.
 * @param int $random_id
 * @param int $until_date The end date of the giveaway, must be at most
 *     [giveaway_period_max](https://core.telegram.org/api/config#giveaway-period-max)
 *     seconds in the future; see [here
 *     »](https://core.telegram.org/api/giveaways) for more info on giveaways.
 * @param string $currency Three-letter ISO 4217
 *     [currency](https://core.telegram.org/bots/payments#supported-currencies)
 *     code
 * @param int $amount Total price in the smallest units of the currency (integer, not float/double).
 *     For example, for a price of `US$ 1.45` pass `amount = 145`. See the exp
 *     parameter in
 *     [currencies.json](https://core.telegram.org/bots/payments/currencies.json), it
 *     shows the number of digits past the decimal point for each currency (2 for the
 *     majority of currencies).
 * @param int $users Number of winners.
 * @param bool $only_new_subscribers If set, only new subscribers starting from the giveaway
 *     creation date will be able to participate to the giveaway.
 * @param bool $winners_are_visible If set, giveaway winners are public and will be listed in a
 *     [messageMediaGiveawayResults](https://docs.madelineproto.xyz/API_docs/constructors/messageMediaGiveawayResults.html)
 *     message that will be automatically sent to the channel once the
 *     giveaway ends.
 * @param list<Type\InputPeer>|null $additional_peers Additional channels that the user must join to
 *     participate to the giveaway can be specified
 *     here.
 * @param list<string>|null $countries_iso2 The set of users that can participate to the giveaway
 *     can be restricted by passing here an explicit whitelist
 *     of up to
 *     [giveaway_countries_max](https://core.telegram.org/api/config#giveaway-countries-max)
 *     countries, specified as two-letter ISO 3166-1 alpha-2
 *     country codes.
 * @param string|null $prize_description Can contain a textual description of additional giveaway
 *     prizes.
 */
final readonly class InputStorePaymentStarsGiveaway implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStorePaymentPurpose
{
    use ConstructorTrait;

    public const TL = 'inputStorePaymentStarsGiveaway';
    public const FLAG_TRUE = ['only_new_subscribers', 'winners_are_visible'];

    public function __construct(
        public int $stars,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $boost_peer,
        public int $random_id,
        public int $until_date,
        public string $currency,
        public int $amount,
        public int $users,
        public bool $only_new_subscribers = false,
        public bool $winners_are_visible = false,
        public ?array $additional_peers = null,
        public ?array $countries_iso2 = null,
        public ?string $prize_description = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: (int) ($data['stars'] ?? 0),
            boost_peer: Hydrator::object($data['boost_peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            random_id: (int) ($data['random_id'] ?? 0),
            until_date: (int) ($data['until_date'] ?? 0),
            currency: (string) ($data['currency'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            users: (int) ($data['users'] ?? 0),
            only_new_subscribers: (bool) ($data['only_new_subscribers'] ?? false),
            winners_are_visible: (bool) ($data['winners_are_visible'] ?? false),
            additional_peers: isset($data['additional_peers']) ? Hydrator::list($data['additional_peers'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class) : null,
            countries_iso2: isset($data['countries_iso2']) ? Hydrator::deep($data['countries_iso2']) : null,
            prize_description: isset($data['prize_description']) ? (string) $data['prize_description'] : null,
        );
    }
}
