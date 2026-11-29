<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateStarGiftAuctionState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStarGiftAuctionState.html
 *
 * @param int $gift_id
 * @param Type\StarGiftAuctionState $state
 */
final readonly class UpdateStarGiftAuctionState implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStarGiftAuctionState';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $gift_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState $state,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift_id: (int) ($data['gift_id'] ?? 0),
            state: Hydrator::object($data['state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState::class),
        );
    }
}
