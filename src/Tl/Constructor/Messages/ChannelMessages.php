<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel messages
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.channelMessages.html
 *
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $count Total number of results were found server-side (may not be all included here)
 * @param list<Type\Message> $messages Found messages
 * @param list<Type\ForumTopic> $topics [Forum
 *     topic](https://core.telegram.org/api/forum#forum-topics)
 *     information
 * @param list<Type\Chat> $chats Chats
 * @param list<Type\User> $users Users
 * @param bool $inexact If set, returned results may be inexact
 * @param int|null $offset_id_offset Indicates the absolute position of `messages[0]` within the
 *     total result set with count `count`. This is useful, for
 *     example, if the result was fetched using `offset_id`, and we
 *     need to display a `progress/total` counter (like `photo 134 of
 *     200`, for all media in a chat, we could simply use `photo
 *     ${offset_id_offset} of ${count}`.
 */
final readonly class ChannelMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
{
    use ConstructorTrait;

    public const TL = 'messages.channelMessages';
    public const FLAG_TRUE = ['inexact'];

    public function __construct(
        public int $pts,
        public int $count,
        public array $messages,
        public array $topics,
        public array $chats,
        public array $users,
        public bool $inexact = false,
        public ?int $offset_id_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
            count: (int) ($data['count'] ?? 0),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            topics: Hydrator::list($data['topics'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            inexact: (bool) ($data['inexact'] ?? false),
            offset_id_offset: isset($data['offset_id_offset']) ? (int) $data['offset_id_offset'] : null,
        );
    }
}
