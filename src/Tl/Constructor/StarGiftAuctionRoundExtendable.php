<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAuctionRoundExtendable attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAuctionRoundExtendable.html
 *
 * @param int $num
 * @param int $duration
 * @param int $extend_top
 * @param int $extend_window
 */
final readonly class StarGiftAuctionRoundExtendable implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionRound
{
    use ConstructorTrait;

    public const TL = 'starGiftAuctionRoundExtendable';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $num,
        public int $duration,
        public int $extend_top,
        public int $extend_window,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            num: (int) ($data['num'] ?? 0),
            duration: (int) ($data['duration'] ?? 0),
            extend_top: (int) ($data['extend_top'] ?? 0),
            extend_window: (int) ($data['extend_window'] ?? 0),
        );
    }
}
