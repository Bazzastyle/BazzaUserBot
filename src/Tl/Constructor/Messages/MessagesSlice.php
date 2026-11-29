<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incomplete list of messages and auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.messagesSlice.html
 *
 * @param int $count Total number of messages in the list
 * @param list<Type\Message> $messages List of messages
 * @param list<Type\ForumTopic> $topics
 * @param list<Type\Chat> $chats List of chats mentioned in messages
 * @param list<Type\User> $users List of users mentioned in messages and chats
 * @param bool $inexact If set, indicates that the results may be inexact
 * @param int|null $next_rate Rate to use in the `offset_rate` parameter in the next call to
 *     [messages.searchGlobal](https://docs.madelineproto.xyz/API_docs/methods/messages.searchGlobal.html)
 * @param int|null $offset_id_offset Indicates the absolute position of `messages[0]` within the
 *     total result set with count `count`. This is useful, for
 *     example, if the result was fetched using `offset_id`, and we
 *     need to display a `progress/total` counter (like `photo 134 of
 *     200`, for all media in a chat, we could simply use `photo
 *     ${offset_id_offset} of ${count}`).
 * @param Type\SearchPostsFlood|null $search_flood [For global post searches
 *     »](https://core.telegram.org/api/search#posts-tab),
 *     the remaining amount of free searches, here
 *     `query_is_free` is related to the current call
 *     only, not to the next paginated call, and all
 *     subsequent pagination calls will always be free.
 */
final readonly class MessagesSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Messages
{
    use ConstructorTrait;

    public const TL = 'messages.messagesSlice';
    public const FLAG_TRUE = ['inexact'];

    public function __construct(
        public int $count,
        public array $messages,
        public array $topics,
        public array $chats,
        public array $users,
        public bool $inexact = false,
        public ?int $next_rate = null,
        public ?int $offset_id_offset = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SearchPostsFlood $search_flood = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            topics: Hydrator::list($data['topics'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            inexact: (bool) ($data['inexact'] ?? false),
            next_rate: isset($data['next_rate']) ? (int) $data['next_rate'] : null,
            offset_id_offset: isset($data['offset_id_offset']) ? (int) $data['offset_id_offset'] : null,
            search_flood: isset($data['search_flood']) ? Hydrator::object($data['search_flood'], \Bazzastyle\BazzaUserBot\Tl\Type\SearchPostsFlood::class) : null,
        );
    }
}
