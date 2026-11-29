<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAuctionRound attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAuctionRound.html
 *
 * @param int $num
 * @param int $duration
 */
final readonly class StarGiftAuctionRound implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionRound
{
    use ConstructorTrait;

    public const TL = 'starGiftAuctionRound';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $num,
        public int $duration,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            num: (int) ($data['num'] ?? 0),
            duration: (int) ($data['duration'] ?? 0),
        );
    }
}
