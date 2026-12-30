<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.unlistedStarGifts attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.unlistedStarGifts.html
 *
 * @param int $count
 * @param list<Type\StarGift> $gifts
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 * @param string|null $next_offset
 */
final readonly class UnlistedStarGifts implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\UnlistedStarGifts
{
    use ConstructorTrait;

    public const TL = 'payments.unlistedStarGifts';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $gifts,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            gifts: Hydrator::list($data['gifts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StarGift::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
