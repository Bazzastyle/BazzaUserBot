<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateStarGiftAuctionUserState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStarGiftAuctionUserState.html
 *
 * @param int $gift_id
 * @param Type\StarGiftAuctionUserState $user_state
 */
final readonly class UpdateStarGiftAuctionUserState implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStarGiftAuctionUserState';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $gift_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionUserState $user_state,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift_id: (int) ($data['gift_id'] ?? 0),
            user_state: Hydrator::object($data['user_state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionUserState::class),
        );
    }
}
