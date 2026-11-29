<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Partial list of chats, more would have to be fetched with pagination
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.chatsSlice.html
 *
 * @param int $count Total number of results that were found server-side (not all are included in
 *     `chats`)
 * @param list<Type\Chat> $chats Chats
 */
final readonly class ChatsSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Chats
{
    use ConstructorTrait;

    public const TL = 'messages.chatsSlice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $chats,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
        );
    }
}
