<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains information about multiple forum topics
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.forumTopics.html
 *
 * @param int $count Total number of topics matching query; may be more than the topics contained in
 *     `topics`, in which case [pagination](https://core.telegram.org/api/offsets) is
 *     required.
 * @param list<Type\ForumTopic> $topics Forum topics
 * @param list<Type\Message> $messages Related messages (contains the messages mentioned by
 *     [forumTopic](https://docs.madelineproto.xyz/API_docs/constructors/forumTopic.html).`top_message`).
 * @param list<Type\Chat> $chats Related chats
 * @param list<Type\User> $users Related users
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param bool $order_by_create_date Whether the returned topics are ordered by creation date; if
 *     set, pagination by `offset_date` should use
 *     [forumTopic](https://docs.madelineproto.xyz/API_docs/constructors/forumTopic.html).`date`;
 *     otherwise topics are ordered by the last message date, so
 *     paginate by the `date` of the
 *     [message](https://docs.madelineproto.xyz/API_docs/types/Message.html)
 *     referenced by
 *     [forumTopic](https://docs.madelineproto.xyz/API_docs/constructors/forumTopic.html).`top_message`.
 * @param list<int>|null $top_icons
 */
final readonly class ForumTopics implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ForumTopics
{
    use ConstructorTrait;

    public const TL = 'messages.forumTopics';
    public const FLAG_TRUE = ['order_by_create_date'];

    public function __construct(
        public int $count,
        public array $topics,
        public array $messages,
        public array $chats,
        public array $users,
        public int $pts,
        public bool $order_by_create_date = false,
        public ?array $top_icons = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            topics: Hydrator::list($data['topics'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            pts: (int) ($data['pts'] ?? 0),
            order_by_create_date: (bool) ($data['order_by_create_date'] ?? false),
            top_icons: isset($data['top_icons']) ? Hydrator::deep($data['top_icons']) : null,
        );
    }
}
