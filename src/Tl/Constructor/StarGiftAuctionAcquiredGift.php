<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAuctionAcquiredGift attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAuctionAcquiredGift.html
 *
 * @param Type\Peer $peer
 * @param int $date
 * @param int $bid_amount
 * @param int $round
 * @param int $pos
 * @param bool $name_hidden
 * @param Type\TextWithEntities|null $message
 * @param int|null $gift_num
 */
final readonly class StarGiftAuctionAcquiredGift implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionAcquiredGift
{
    use ConstructorTrait;

    public const TL = 'starGiftAuctionAcquiredGift';
    public const FLAG_TRUE = ['name_hidden'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $date,
        public int $bid_amount,
        public int $round,
        public int $pos,
        public bool $name_hidden = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $message = null,
        public ?int $gift_num = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            bid_amount: (int) ($data['bid_amount'] ?? 0),
            round: (int) ($data['round'] ?? 0),
            pos: (int) ($data['pos'] ?? 0),
            name_hidden: (bool) ($data['name_hidden'] ?? false),
            message: isset($data['message']) ? Hydrator::object($data['message'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
            gift_num: isset($data['gift_num']) ? (int) $data['gift_num'] : null,
        );
    }
}
