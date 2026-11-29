<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Channels;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A list of peers that can be used to send messages in a specific group
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channels.sendAsPeers.html
 *
 * @param list<Type\SendAsPeer> $peers Peers that can be used to send messages to the group
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 */
final readonly class SendAsPeers implements \Bazzastyle\BazzaUserBot\Tl\Type\Channels\SendAsPeers
{
    use ConstructorTrait;

    public const TL = 'channels.sendAsPeers';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $peers,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SendAsPeer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
