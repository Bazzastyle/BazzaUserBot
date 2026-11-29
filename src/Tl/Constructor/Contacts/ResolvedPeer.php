<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Resolved peer
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.resolvedPeer.html
 *
 * @param Type\Peer $peer The peer
 * @param list<Type\Chat> $chats Chats
 * @param list<Type\User> $users Users
 */
final readonly class ResolvedPeer implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ResolvedPeer
{
    use ConstructorTrait;

    public const TL = 'contacts.resolvedPeer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
