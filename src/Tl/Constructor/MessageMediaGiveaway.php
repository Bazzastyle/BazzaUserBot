<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a giveaway, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaGiveaway.html
 *
 * @param list<int> $channels The channels that the user must join to participate in the giveaway.
 * @param int $quantity Number of [Telegram Premium](https://core.telegram.org/api/premium)
 *     subscriptions given away.
 * @param int $until_date The end date of the giveaway.
 * @param bool $only_new_subscribers If set, only new subscribers starting from the giveaway
 *     creation date will be able to participate to the giveaway.
 * @param bool $winners_are_visible If set, giveaway winners are public and will be listed in a
 *     [messageMediaGiveawayResults](https://docs.madelineproto.xyz/API_docs/constructors/messageMediaGiveawayResults.html)
 *     message that will be automatically sent to the channel once the
 *     giveaway ends.
 * @param list<string>|null $countries_iso2 If set, only users residing in these countries can
 *     participate in the giveaway, (specified as a list of
 *     two-letter ISO 3166-1 alpha-2 country codes); otherwise
 *     there are no country-based limitations.
 * @param string|null $prize_description Can contain a textual description of additional giveaway
 *     prizes.
 * @param int|null $months Duration in months of each [Telegram
 *     Premium](https://core.telegram.org/api/premium) subscription in the
 *     giveaway.
 * @param int|null $stars For [Telegram Star
 *     giveaways](https://core.telegram.org/api/stars#star-giveaways), the total
 *     number of Telegram Stars being given away.
 */
final readonly class MessageMediaGiveaway implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaGiveaway';
    public const FLAG_TRUE = ['only_new_subscribers', 'winners_are_visible'];

    public function __construct(
        public array $channels,
        public int $quantity,
        public int $until_date,
        public bool $only_new_subscribers = false,
        public bool $winners_are_visible = false,
        public ?array $countries_iso2 = null,
        public ?string $prize_description = null,
        public ?int $months = null,
        public ?int $stars = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channels: (array) Hydrator::deep($data['channels'] ?? []),
            quantity: (int) ($data['quantity'] ?? 0),
            until_date: (int) ($data['until_date'] ?? 0),
            only_new_subscribers: (bool) ($data['only_new_subscribers'] ?? false),
            winners_are_visible: (bool) ($data['winners_are_visible'] ?? false),
            countries_iso2: isset($data['countries_iso2']) ? Hydrator::deep($data['countries_iso2']) : null,
            prize_description: isset($data['prize_description']) ? (string) $data['prize_description'] : null,
            months: isset($data['months']) ? (int) $data['months'] : null,
            stars: isset($data['stars']) ? (int) $data['stars'] : null,
        );
    }
}
