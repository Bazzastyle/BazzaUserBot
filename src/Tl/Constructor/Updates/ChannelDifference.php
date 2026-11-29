<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The new updates
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.channelDifference.html
 *
 * @param int $pts The [PTS](https://core.telegram.org/api/updates) from which to start getting
 *     updates the next time
 * @param list<Type\Message> $new_messages New messages
 * @param list<Type\Update> $other_updates Other updates
 * @param list<Type\Chat> $chats Chats
 * @param list<Type\User> $users Users
 * @param bool $final Whether there are more updates to be fetched using getDifference, starting
 *     from the provided `pts`
 * @param int|null $timeout Clients are supposed to refetch the channel difference after timeout
 *     seconds have elapsed, if the user is [currently viewing the chat, see
 *     here
 *     »](https://core.telegram.org/api/updates#subscribing-to-updates-of-channels-supergroups)
 *     for more info.
 * @param list<Type\ForumTopic>|null $topics
 */
final readonly class ChannelDifference implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\ChannelDifference
{
    use ConstructorTrait;

    public const TL = 'updates.channelDifference';
    public const FLAG_TRUE = ['final'];

    public function __construct(
        public int $pts,
        public array $new_messages,
        public array $other_updates,
        public array $chats,
        public array $users,
        public bool $final = false,
        public ?int $timeout = null,
        public ?array $topics = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
            new_messages: Hydrator::list($data['new_messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            other_updates: Hydrator::list($data['other_updates'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Update::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            final: (bool) ($data['final'] ?? false),
            timeout: isset($data['timeout']) ? (int) $data['timeout'] : null,
            topics: isset($data['topics']) ? Hydrator::list($data['topics'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
