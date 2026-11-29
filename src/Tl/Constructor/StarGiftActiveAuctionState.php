<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftActiveAuctionState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftActiveAuctionState.html
 *
 * @param Type\StarGift $gift
 * @param Type\StarGiftAuctionState $state
 * @param Type\StarGiftAuctionUserState $user_state
 */
final readonly class StarGiftActiveAuctionState implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftActiveAuctionState
{
    use ConstructorTrait;

    public const TL = 'starGiftActiveAuctionState';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState $state,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionUserState $user_state,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            state: Hydrator::object($data['state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState::class),
            user_state: Hydrator::object($data['user_state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionUserState::class),
        );
    }
}
