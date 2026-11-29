<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info on successfully imported contacts.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.importedContacts.html
 *
 * @param list<Type\ImportedContact> $imported List of successfully imported contacts
 * @param list<Type\PopularContact> $popular_invites Popular contacts
 * @param list<int> $retry_contacts List of contact ids that could not be imported due to system
 *     limitation and will need to be imported at a later date.
 * @param list<Type\User> $users List of users
 */
final readonly class ImportedContacts implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ImportedContacts
{
    use ConstructorTrait;

    public const TL = 'contacts.importedContacts';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $imported,
        public array $popular_invites,
        public array $retry_contacts,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            imported: Hydrator::list($data['imported'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ImportedContact::class),
            popular_invites: Hydrator::list($data['popular_invites'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PopularContact::class),
            retry_contacts: (array) Hydrator::deep($data['retry_contacts'] ?? []),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
