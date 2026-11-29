<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about one or more boosts applied by a specific user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/boost.html
 *
 * @param string $id Unique ID for this set of boosts.
 * @param int $date When was the boost applied
 * @param int $expires When does the boost expire
 * @param bool $gift Whether this boost was applied because the channel/supergroup [directly gifted
 *     a subscription to the user](https://core.telegram.org/api/giveaways).
 * @param bool $giveaway Whether this boost was applied because the user was chosen in a [giveaway
 *     started by the
 *     channel/supergroup](https://core.telegram.org/api/giveaways).
 * @param bool $unclaimed If set, the user hasn't yet invoked
 *     [payments.applyGiftCode](https://docs.madelineproto.xyz/API_docs/methods/payments.applyGiftCode.html)
 *     to claim a subscription gifted [directly or in a giveaway by the
 *     channel](https://core.telegram.org/api/giveaways).
 * @param int|null $user_id ID of the user that applied the boost.
 * @param int|null $giveaway_msg_id The message ID of the
 *     [giveaway](https://core.telegram.org/api/giveaways)
 * @param string|null $used_gift_slug The created Telegram Premium gift code, only set if either
 *     `gift` or `giveaway` are set AND it is either a gift code for
 *     the currently logged in user or if it was already claimed.
 * @param int|null $multiplier If set, this boost counts as `multiplier` boosts, otherwise it counts
 *     as a single boost.
 * @param int|null $stars Number of Telegram Stars distributed among the winners of the giveaway.
 */
final readonly class Boost implements \Bazzastyle\BazzaUserBot\Tl\Type\Boost
{
    use ConstructorTrait;

    public const TL = 'boost';
    public const FLAG_TRUE = ['gift', 'giveaway', 'unclaimed'];

    public function __construct(
        public string $id,
        public int $date,
        public int $expires,
        public bool $gift = false,
        public bool $giveaway = false,
        public bool $unclaimed = false,
        public ?int $user_id = null,
        public ?int $giveaway_msg_id = null,
        public ?string $used_gift_slug = null,
        public ?int $multiplier = null,
        public ?int $stars = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            expires: (int) ($data['expires'] ?? 0),
            gift: (bool) ($data['gift'] ?? false),
            giveaway: (bool) ($data['giveaway'] ?? false),
            unclaimed: (bool) ($data['unclaimed'] ?? false),
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : null,
            giveaway_msg_id: isset($data['giveaway_msg_id']) ? (int) $data['giveaway_msg_id'] : null,
            used_gift_slug: isset($data['used_gift_slug']) ? (string) $data['used_gift_slug'] : null,
            multiplier: isset($data['multiplier']) ? (int) $data['multiplier'] : null,
            stars: isset($data['stars']) ? (int) $data['stars'] : null,
        );
    }
}
