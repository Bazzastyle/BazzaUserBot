<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about found messages sent on a specific day
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.searchResultsCalendar.html
 *
 * @param int $count Total number of results matching query
 * @param int $min_date Starting timestamp of attached messages
 * @param int $min_msg_id Ending timestamp of attached messages
 * @param list<Type\SearchResultsCalendarPeriod> $periods Used to split the `messages` by days:
 *     multiple
 *     [SearchResultsCalendarPeriod](https://docs.madelineproto.xyz/API_docs/types/SearchResultsCalendarPeriod.html)
 *     constructors are returned, each containing
 *     information about the first, last and
 *     total number of messages matching the
 *     filter that were sent on a specific day.
 *     This information can be easily used to
 *     split the returned `messages` by day.
 * @param list<Type\Message> $messages Messages
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param bool $inexact If set, indicates that the results may be inexact
 * @param int|null $offset_id_offset Indicates the absolute position of `messages[0]` within the
 *     total result set with count `count`. This is useful, for
 *     example, if we need to display a `progress/total` counter (like
 *     `photo 134 of 200`, for all media in a chat, we could simply
 *     use `photo ${offset_id_offset} of ${count}`.
 */
final readonly class SearchResultsCalendar implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SearchResultsCalendar
{
    use ConstructorTrait;

    public const TL = 'messages.searchResultsCalendar';
    public const FLAG_TRUE = ['inexact'];

    public function __construct(
        public int $count,
        public int $min_date,
        public int $min_msg_id,
        public array $periods,
        public array $messages,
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
            count: (int) ($data['count'] ?? 0),
            min_date: (int) ($data['min_date'] ?? 0),
            min_msg_id: (int) ($data['min_msg_id'] ?? 0),
            periods: Hydrator::list($data['periods'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SearchResultsCalendarPeriod::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            inexact: (bool) ($data['inexact'] ?? false),
            offset_id_offset: isset($data['offset_id_offset']) ? (int) $data['offset_id_offset'] : null,
        );
    }
}
