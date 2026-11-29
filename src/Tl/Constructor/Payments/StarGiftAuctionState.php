<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftAuctionState attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftAuctionState.html
 *
 * @param Type\StarGift $gift
 * @param Type\StarGiftAuctionState $state
 * @param Type\StarGiftAuctionUserState $user_state
 * @param int $timeout
 * @param list<Type\User> $users
 * @param list<Type\Chat> $chats
 */
final readonly class StarGiftAuctionState implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftAuctionState
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftAuctionState';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState $state,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionUserState $user_state,
        public int $timeout,
        public array $users,
        public array $chats,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            state: Hydrator::object($data['state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionState::class),
            user_state: Hydrator::object($data['user_state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAuctionUserState::class),
            timeout: (int) ($data['timeout'] ?? 0),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
        );
    }
}
