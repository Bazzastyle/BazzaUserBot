<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Users found by name substring and auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.found.html
 *
 * @param list<Type\Peer> $my_results Personalized results
 * @param list<Type\Peer> $results List of found user identifiers
 * @param list<Type\Chat> $chats Found chats
 * @param list<Type\User> $users List of users
 */
final readonly class Found implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Found
{
    use ConstructorTrait;

    public const TL = 'contacts.found';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $my_results,
        public array $results,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            my_results: Hydrator::list($data['my_results'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            results: Hydrator::list($data['results'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
