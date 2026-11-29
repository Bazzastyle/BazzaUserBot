<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Sponsored peers.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.sponsoredPeers.html
 *
 * @param list<Type\SponsoredPeer> $peers Sponsored peers.
 * @param list<Type\Chat> $chats Info about sponsored chats and channels
 * @param list<Type\User> $users Info about sponsored users
 */
final readonly class SponsoredPeers implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\SponsoredPeers
{
    use ConstructorTrait;

    public const TL = 'contacts.sponsoredPeers';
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
            peers: Hydrator::list($data['peers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SponsoredPeer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
