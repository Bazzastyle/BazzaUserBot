<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Chatlists;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Updated information about a chat folder deep link ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatlists.chatlistUpdates.html
 *
 * @param list<Type\Peer> $missing_peers New peers to join
 * @param list<Type\Chat> $chats Related chat information
 * @param list<Type\User> $users Related user information
 */
final readonly class ChatlistUpdates implements \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ChatlistUpdates
{
    use ConstructorTrait;

    public const TL = 'chatlists.chatlistUpdates';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $missing_peers,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            missing_peers: Hydrator::list($data['missing_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
