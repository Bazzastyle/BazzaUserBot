<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about quick reply shortcuts ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.quickReplies.html
 *
 * @param list<Type\QuickReply> $quick_replies Quick reply shortcuts.
 * @param list<Type\Message> $messages Messages mentioned in `quick_replies`.
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 */
final readonly class QuickReplies implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\QuickReplies
{
    use ConstructorTrait;

    public const TL = 'messages.quickReplies';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $quick_replies,
        public array $messages,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            quick_replies: Hydrator::list($data['quick_replies'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\QuickReply::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
