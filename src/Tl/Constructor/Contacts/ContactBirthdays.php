<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Birthday information of our contacts.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.contactBirthdays.html
 *
 * @param list<Type\ContactBirthday> $contacts Birthday info
 * @param list<Type\User> $users User information
 */
final readonly class ContactBirthdays implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\ContactBirthdays
{
    use ConstructorTrait;

    public const TL = 'contacts.contactBirthdays';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $contacts,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            contacts: Hydrator::list($data['contacts'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ContactBirthday::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
