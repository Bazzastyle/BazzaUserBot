<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Chatlists;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Updated info about a chat folder deep link » we already imported.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatlists.chatlistInviteAlready.html
 *
 * @param int $filter_id ID of the imported folder
 * @param list<Type\Peer> $missing_peers New peers to be imported
 * @param list<Type\Peer> $already_peers Peers that were already imported
 * @param list<Type\Chat> $chats Related chat information
 * @param list<Type\User> $users Related user information
 */
final readonly class ChatlistInviteAlready implements \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ChatlistInvite
{
    use ConstructorTrait;

    public const TL = 'chatlists.chatlistInviteAlready';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $filter_id,
        public array $missing_peers,
        public array $already_peers,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            filter_id: (int) ($data['filter_id'] ?? 0),
            missing_peers: Hydrator::list($data['missing_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            already_peers: Hydrator::list($data['already_peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
