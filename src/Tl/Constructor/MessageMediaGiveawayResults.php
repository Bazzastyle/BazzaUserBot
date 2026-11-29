<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A giveaway with public winners has finished, this constructor contains info about the winners.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaGiveawayResults.html
 *
 * @param int $channel_id ID of the channel/supergroup that was automatically
 *     [boosted](https://core.telegram.org/api/boost) by the winners of the
 *     giveaway for duration of the Premium subscription.
 * @param int $launch_msg_id Identifier of the message with the giveaway in `channel_id`.
 * @param int $winners_count Total number of winners in the giveaway.
 * @param int $unclaimed_count Number of not-yet-claimed prizes.
 * @param list<int> $winners Up to 100 user identifiers of the winners of the giveaway.
 * @param int $until_date Point in time (Unix timestamp) when the winners were selected. May be
 *     bigger than winners selection date specified in initial parameters of the
 *     giveaway.
 * @param bool $only_new_subscribers If set, only new subscribers starting from the giveaway
 *     creation date participated in the giveaway.
 * @param bool $refunded If set, the giveaway was canceled and was fully refunded.
 * @param int|null $additional_peers_count Number of other channels that participated in the
 *     giveaway.
 * @param int|null $months Duration in months of each [Telegram
 *     Premium](https://core.telegram.org/api/premium) subscription in the
 *     giveaway.
 * @param int|null $stars For [Telegram Star
 *     giveaways](https://core.telegram.org/api/stars#star-giveaways), the total
 *     number of Telegram Stars being given away.
 * @param string|null $prize_description Can contain a textual description of additional giveaway
 *     prizes.
 */
final readonly class MessageMediaGiveawayResults implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaGiveawayResults';
    public const FLAG_TRUE = ['only_new_subscribers', 'refunded'];

    public function __construct(
        public int $channel_id,
        public int $launch_msg_id,
        public int $winners_count,
        public int $unclaimed_count,
        public array $winners,
        public int $until_date,
        public bool $only_new_subscribers = false,
        public bool $refunded = false,
        public ?int $additional_peers_count = null,
        public ?int $months = null,
        public ?int $stars = null,
        public ?string $prize_description = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            launch_msg_id: (int) ($data['launch_msg_id'] ?? 0),
            winners_count: (int) ($data['winners_count'] ?? 0),
            unclaimed_count: (int) ($data['unclaimed_count'] ?? 0),
            winners: (array) Hydrator::deep($data['winners'] ?? []),
            until_date: (int) ($data['until_date'] ?? 0),
            only_new_subscribers: (bool) ($data['only_new_subscribers'] ?? false),
            refunded: (bool) ($data['refunded'] ?? false),
            additional_peers_count: isset($data['additional_peers_count']) ? (int) $data['additional_peers_count'] : null,
            months: isset($data['months']) ? (int) $data['months'] : null,
            stars: isset($data['stars']) ? (int) $data['stars'] : null,
            prize_description: isset($data['prize_description']) ? (string) $data['prize_description'] : null,
        );
    }
}
