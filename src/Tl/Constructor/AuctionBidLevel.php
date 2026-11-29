<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * auctionBidLevel attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/auctionBidLevel.html
 *
 * @param int $pos
 * @param int $amount
 * @param int $date
 */
final readonly class AuctionBidLevel implements \Bazzastyle\BazzaUserBot\Tl\Type\AuctionBidLevel
{
    use ConstructorTrait;

    public const TL = 'auctionBidLevel';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $pos,
        public int $amount,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pos: (int) ($data['pos'] ?? 0),
            amount: (int) ($data['amount'] ?? 0),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
