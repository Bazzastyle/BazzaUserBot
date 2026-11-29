<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full list of messages with auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.messages.html
 *
 * @param list<Type\Message> $messages List of messages
 * @param list<Type\ForumTopic> $topics
 * @param list<Type\Chat> $chats List of chats mentioned in dialogs
 * @param list<Type\User> $users List of users mentioned in messages and chats
 */
final readonly class Messages implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
{
    use ConstructorTrait;

    public const TL = 'messages.messages';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $messages,
        public array $topics,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            topics: Hydrator::list($data['topics'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
