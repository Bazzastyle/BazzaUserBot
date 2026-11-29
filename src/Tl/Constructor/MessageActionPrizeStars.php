<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * You won some Telegram Stars in a Telegram Star giveaway ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionPrizeStars.html
 *
 * @param int $stars The number of Telegram Stars you won
 * @param string $transaction_id ID of the telegram star transaction.
 * @param Type\Peer $boost_peer Identifier of the peer that was automatically boosted by the winners
 *     of the giveaway.
 * @param int $giveaway_msg_id ID of the message containing the
 *     [messageMediaGiveaway](https://docs.madelineproto.xyz/API_docs/constructors/messageMediaGiveaway.html)
 * @param bool $unclaimed If set, this indicates the reverse transaction that refunds the remaining
 *     stars to the creator of a giveaway if, when the giveaway ends, the number
 *     of members in the channel is smaller than the number of winners in the
 *     giveaway.
 */
final readonly class MessageActionPrizeStars implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionPrizeStars';
    public const FLAG_TRUE = ['unclaimed'];

    public function __construct(
        public int $stars,
        public string $transaction_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $boost_peer,
        public int $giveaway_msg_id,
        public bool $unclaimed = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars: (int) ($data['stars'] ?? 0),
            transaction_id: (string) ($data['transaction_id'] ?? ''),
            boost_peer: Hydrator::object($data['boost_peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            giveaway_msg_id: (int) ($data['giveaway_msg_id'] ?? 0),
            unclaimed: (bool) ($data['unclaimed'] ?? false),
        );
    }
}
