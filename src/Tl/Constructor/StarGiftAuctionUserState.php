<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAuctionUserState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAuctionUserState.html
 *
 * @param int $acquired_count
 * @param bool $returned
 * @param int|null $bid_amount
 * @param int|null $bid_date
 * @param int|null $min_bid_amount
 * @param Type\Peer|null $bid_peer
 */
final readonly class StarGiftAuctionUserState implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionUserState
{
    use ConstructorTrait;

    public const TL = 'starGiftAuctionUserState';
    public const FLAG_TRUE = ['returned'];

    public function __construct(
        public int $acquired_count,
        public bool $returned = false,
        public ?int $bid_amount = null,
        public ?int $bid_date = null,
        public ?int $min_bid_amount = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $bid_peer = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            acquired_count: (int) ($data['acquired_count'] ?? 0),
            returned: (bool) ($data['returned'] ?? false),
            bid_amount: isset($data['bid_amount']) ? (int) $data['bid_amount'] : null,
            bid_date: isset($data['bid_date']) ? (int) $data['bid_date'] : null,
            min_bid_amount: isset($data['min_bid_amount']) ? (int) $data['min_bid_amount'] : null,
            bid_peer: isset($data['bid_peer']) ? Hydrator::object($data['bid_peer'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
        );
    }
}
