<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incomplete list of blocked users.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.blockedSlice.html
 *
 * @param int $count Total number of elements in the list
 * @param list<Type\PeerBlocked> $blocked List of blocked users
 * @param list<Type\Chat> $chats Blocked chats
 * @param list<Type\User> $users List of users
 */
final readonly class BlockedSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Blocked
{
    use ConstructorTrait;

    public const TL = 'contacts.blockedSlice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $blocked,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            blocked: Hydrator::list($data['blocked'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PeerBlocked::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
