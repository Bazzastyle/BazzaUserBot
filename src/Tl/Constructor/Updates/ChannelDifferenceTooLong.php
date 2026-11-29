<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The provided pts + limit < remote pts. Simply, there are too many updates to be fetched (more
 *     than limit), the client has to resolve the update gap in one of the following ways (assuming the
 *     existence of a persistent database to locally store messages)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.channelDifferenceTooLong.html
 *
 * @param Type\Dialog $dialog Dialog containing the latest
 *     [PTS](https://core.telegram.org/api/updates) that can be used to reset
 *     the channel state
 * @param list<Type\Message> $messages The latest messages
 * @param list<Type\Chat> $chats Chats from messages
 * @param list<Type\User> $users Users from messages
 * @param bool $final Whether there are more updates that must be fetched (always false)
 * @param int|null $timeout Clients are supposed to refetch the channel difference after timeout
 *     seconds have elapsed
 * @param list<Type\ForumTopic>|null $topics
 */
final readonly class ChannelDifferenceTooLong implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\ChannelDifference
{
    use ConstructorTrait;

    public const TL = 'updates.channelDifferenceTooLong';
    public const FLAG_TRUE = ['final'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Dialog $dialog,
        public array $messages,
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
            dialog: Hydrator::object($data['dialog'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Dialog::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            final: (bool) ($data['final'] ?? false),
            timeout: isset($data['timeout']) ? (int) $data['timeout'] : null,
            topics: isset($data['topics']) ? Hydrator::list($data['topics'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
