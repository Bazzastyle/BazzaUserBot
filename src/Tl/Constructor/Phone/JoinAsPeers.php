<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Phone;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A list of peers that can be used to join a group call, presenting yourself as a specific
 *     user/channel.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/phone.joinAsPeers.html
 *
 * @param list<Type\Peer> $peers Peers
 * @param list<Type\Chat> $chats Chats mentioned in the peers vector
 * @param list<Type\User> $users Users mentioned in the peers vector
 */
final readonly class JoinAsPeers implements \Bazzastyle\BazzaUserBot\Tl\Type\Phone\JoinAsPeers
{
    use ConstructorTrait;

    public const TL = 'phone.joinAsPeers';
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
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
