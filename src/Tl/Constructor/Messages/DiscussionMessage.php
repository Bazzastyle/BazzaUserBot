<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about a message thread
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.discussionMessage.html
 *
 * @param list<Type\Message> $messages The messages from which the thread starts. The messages are
 *     returned in reverse chronological order (i.e., in order of
 *     decreasing message ID).
 * @param int $unread_count Number of unread messages
 * @param list<Type\Chat> $chats Chats mentioned in constructor
 * @param list<Type\User> $users Users mentioned in constructor
 * @param int|null $max_id Message ID of latest reply in this
 *     [thread](https://core.telegram.org/api/threads)
 * @param int|null $read_inbox_max_id Message ID of latest read incoming message in this
 *     [thread](https://core.telegram.org/api/threads)
 * @param int|null $read_outbox_max_id Message ID of latest read outgoing message in this
 *     [thread](https://core.telegram.org/api/threads)
 */
final readonly class DiscussionMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\DiscussionMessage
{
    use ConstructorTrait;

    public const TL = 'messages.discussionMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $messages,
        public int $unread_count,
        public array $chats,
        public array $users,
        public ?int $max_id = null,
        public ?int $read_inbox_max_id = null,
        public ?int $read_outbox_max_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            unread_count: (int) ($data['unread_count'] ?? 0),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            max_id: isset($data['max_id']) ? (int) $data['max_id'] : null,
            read_inbox_max_id: isset($data['read_inbox_max_id']) ? (int) $data['read_inbox_max_id'] : null,
            read_outbox_max_id: isset($data['read_outbox_max_id']) ? (int) $data['read_outbox_max_id'] : null,
        );
    }
}
