<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The current user's contact list and info on users.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.contacts.html
 *
 * @param list<Type\Contact> $contacts Contact list
 * @param int $saved_count Number of contacts that were saved successfully
 * @param list<Type\User> $users User list
 */
final readonly class Contacts implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Contacts
{
    use ConstructorTrait;

    public const TL = 'contacts.contacts';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $contacts,
        public int $saved_count,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            contacts: Hydrator::list($data['contacts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Contact::class),
            saved_count: (int) ($data['saved_count'] ?? 0),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
