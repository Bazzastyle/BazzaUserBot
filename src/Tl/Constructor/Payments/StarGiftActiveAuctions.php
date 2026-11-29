<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftActiveAuctions attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftActiveAuctions.html
 *
 * @param list<Type\StarGiftActiveAuctionState> $auctions
 * @param list<Type\User> $users
 * @param list<Type\Chat> $chats
 */
final readonly class StarGiftActiveAuctions implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftActiveAuctions
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftActiveAuctions';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $auctions,
        public array $users,
        public array $chats,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            auctions: Hydrator::list($data['auctions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftActiveAuctionState::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
        );
    }
}
