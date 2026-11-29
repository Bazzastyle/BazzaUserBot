<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.uniqueStarGift.html
 *
 * @param Type\StarGift $gift The
 *     [starGiftUnique](https://docs.madelineproto.xyz/API_docs/constructors/starGiftUnique.html)
 *     constructor.
 * @param list<Type\Chat> $chats Chats mentioned in the `gift` field.
 * @param list<Type\User> $users Users mentioned in the `gift` field.
 */
final readonly class UniqueStarGift implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UniqueStarGift
{
    use ConstructorTrait;

    public const TL = 'payments.uniqueStarGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGift $gift,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            gift: Hydrator::object($data['gift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
