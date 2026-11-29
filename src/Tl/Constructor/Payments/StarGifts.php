<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Available gifts ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGifts.html
 *
 * @param int $hash
 * @param list<Type\StarGift> $gifts List of available gifts.
 * @param list<Type\Chat> $chats Chats mentioned in the `gifts` field.
 * @param list<Type\User> $users Users mentioned in the `gifts` field.
 */
final readonly class StarGifts implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGifts
{
    use ConstructorTrait;

    public const TL = 'payments.starGifts';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $hash,
        public array $gifts,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            hash: (int) ($data['hash'] ?? 0),
            gifts: Hydrator::list($data['gifts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
