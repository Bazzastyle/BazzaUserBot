<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full info about a channel, supergroup, gigagroup or basic group.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.chatFull.html
 *
 * @param Type\ChatFull $full_chat Full info
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 */
final readonly class ChatFull implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatFull
{
    use ConstructorTrait;

    public const TL = 'messages.chatFull';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatFull $full_chat,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            full_chat: Hydrator::object($data['full_chat'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatFull::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
