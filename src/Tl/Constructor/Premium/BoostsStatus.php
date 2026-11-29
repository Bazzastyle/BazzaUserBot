<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Premium;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about the current boost status of a peer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/premium.boostsStatus.html
 *
 * @param int $level The current boost level of the channel/supergroup.
 * @param int $current_level_boosts The number of boosts acquired so far in the current level.
 * @param int $boosts Total number of boosts acquired so far.
 * @param string $boost_url [Boost deep link »](https://core.telegram.org/api/links#boost-links)
 *     that can be used to boost the chat.
 * @param bool $my_boost Whether we're currently boosting this channel/supergroup, `my_boost_slots`
 *     will also be set.
 * @param int|null $gift_boosts The number of boosts acquired from created Telegram Premium [gift
 *     codes](https://core.telegram.org/api/giveaways) and
 *     [giveaways](https://core.telegram.org/api/giveaways); only returned
 *     to channel/supergroup admins.
 * @param int|null $next_level_boosts Total number of boosts needed to reach the next level; if
 *     absent, the next level isn't available.
 * @param Type\StatsPercentValue|null $premium_audience Only returned to channel/supergroup admins:
 *     contains the approximated number of Premium
 *     users subscribed to the channel/supergroup,
 *     related to the total number of subscribers.
 * @param list<Type\PrepaidGiveaway>|null $prepaid_giveaways A list of prepaid
 *     [giveaways](https://core.telegram.org/api/giveaways)
 *     available for the chat; only returned
 *     to channel/supergroup admins.
 * @param list<int>|null $my_boost_slots Indicates which of our [boost
 *     slots](https://core.telegram.org/api/boost) we've assigned
 *     to this peer (populated if `my_boost` is set).
 */
final readonly class BoostsStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\Premium\BoostsStatus
{
    use ConstructorTrait;

    public const TL = 'premium.boostsStatus';
    public const FLAG_TRUE = ['my_boost'];

    public function __construct(
        public int $level,
        public int $current_level_boosts,
        public int $boosts,
        public string $boost_url,
        public bool $my_boost = false,
        public ?int $gift_boosts = null,
        public ?int $next_level_boosts = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StatsPercentValue $premium_audience = null,
        public ?array $prepaid_giveaways = null,
        public ?array $my_boost_slots = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            level: (int) ($data['level'] ?? 0),
            current_level_boosts: (int) ($data['current_level_boosts'] ?? 0),
            boosts: (int) ($data['boosts'] ?? 0),
            boost_url: (string) ($data['boost_url'] ?? ''),
            my_boost: (bool) ($data['my_boost'] ?? false),
            gift_boosts: isset($data['gift_boosts']) ? (int) $data['gift_boosts'] : null,
            next_level_boosts: isset($data['next_level_boosts']) ? (int) $data['next_level_boosts'] : null,
            premium_audience: isset($data['premium_audience']) ? Hydrator::object($data['premium_audience'], \Bazzastyle\BazzaUserBot\Tl\Type\StatsPercentValue::class) : null,
            prepaid_giveaways: isset($data['prepaid_giveaways']) ? Hydrator::list($data['prepaid_giveaways'], \Bazzastyle\BazzaUserBot\Tl\Type\PrepaidGiveaway::class) : null,
            my_boost_slots: isset($data['my_boost_slots']) ? Hydrator::deep($data['my_boost_slots']) : null,
        );
    }
}
