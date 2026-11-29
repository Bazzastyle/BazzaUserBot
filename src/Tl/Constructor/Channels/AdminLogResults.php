<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Admin log events
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.adminLogResults.html
 *
 * @param list<Type\ChannelAdminLogEvent> $events Admin log events
 * @param list<Type\Chat> $chats Chats mentioned in events
 * @param list<Type\User> $users Users mentioned in events
 */
final readonly class AdminLogResults implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\AdminLogResults
{
    use ConstructorTrait;

    public const TL = 'channels.adminLogResults';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $events,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            events: Hydrator::list($data['events'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEvent::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
