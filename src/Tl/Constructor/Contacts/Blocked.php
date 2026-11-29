<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full list of blocked users.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.blocked.html
 *
 * @param list<Type\PeerBlocked> $blocked List of blocked users
 * @param list<Type\Chat> $chats Blocked chats
 * @param list<Type\User> $users List of users
 */
final readonly class Blocked implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Blocked
{
    use ConstructorTrait;

    public const TL = 'contacts.blocked';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $blocked,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blocked: Hydrator::list($data['blocked'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PeerBlocked::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
