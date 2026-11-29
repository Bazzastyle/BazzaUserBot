<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Top peers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.topPeers.html
 *
 * @param list<Type\TopPeerCategoryPeers> $categories Top peers by top peer category
 * @param list<Type\Chat> $chats Chats
 * @param list<Type\User> $users Users
 */
final readonly class TopPeers implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\TopPeers
{
    use ConstructorTrait;

    public const TL = 'contacts.topPeers';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $categories,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            categories: Hydrator::list($data['categories'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\TopPeerCategoryPeers::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
