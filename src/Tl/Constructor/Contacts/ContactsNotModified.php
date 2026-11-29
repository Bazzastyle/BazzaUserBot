<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Contacts;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contact list on the server is the same as the list on the client.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contacts.contactsNotModified.html
 */
final readonly class ContactsNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Contacts\Contacts
{
    use ConstructorTrait;

    public const TL = 'contacts.contactsNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
