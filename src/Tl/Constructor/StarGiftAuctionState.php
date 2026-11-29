<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAuctionState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAuctionState.html
 *
 * @param int $version
 * @param int $start_date
 * @param int $end_date
 * @param int $min_bid_amount
 * @param list<Type\AuctionBidLevel> $bid_levels
 * @param list<int> $top_bidders
 * @param int $next_round_at
 * @param int $last_gift_num
 * @param int $gifts_left
 * @param int $current_round
 * @param int $total_rounds
 * @param list<Type\StarGiftAuctionRound> $rounds
 */
final readonly class StarGiftAuctionState implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState
{
    use ConstructorTrait;

    public const TL = 'starGiftAuctionState';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $version,
        public int $start_date,
        public int $end_date,
        public int $min_bid_amount,
        public array $bid_levels,
        public array $top_bidders,
        public int $next_round_at,
        public int $last_gift_num,
        public int $gifts_left,
        public int $current_round,
        public int $total_rounds,
        public array $rounds,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            version: (int) ($data['version'] ?? 0),
            start_date: (int) ($data['start_date'] ?? 0),
            end_date: (int) ($data['end_date'] ?? 0),
            min_bid_amount: (int) ($data['min_bid_amount'] ?? 0),
            bid_levels: Hydrator::list($data['bid_levels'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\AuctionBidLevel::class),
            top_bidders: (array) Hydrator::deep($data['top_bidders'] ?? []),
            next_round_at: (int) ($data['next_round_at'] ?? 0),
            last_gift_num: (int) ($data['last_gift_num'] ?? 0),
            gifts_left: (int) ($data['gifts_left'] ?? 0),
            current_round: (int) ($data['current_round'] ?? 0),
            total_rounds: (int) ($data['total_rounds'] ?? 0),
            rounds: Hydrator::list($data['rounds'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionRound::class),
        );
    }
}
