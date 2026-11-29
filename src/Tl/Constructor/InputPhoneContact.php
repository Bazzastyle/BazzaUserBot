<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Phone contact.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputPhoneContact.html
 *
 * @param int $client_id An arbitrary 64-bit integer: it should be set, for example, to an
 *     incremental number when using
 *     [contacts.importContacts](https://docs.madelineproto.xyz/API_docs/methods/contacts.importContacts.html),
 *     in order to retry importing only the contacts that weren't imported
 *     successfully, according to the client_ids returned in
 *     [contacts.importedContacts](https://docs.madelineproto.xyz/API_docs/constructors/contacts.importedContacts.html).`retry_contacts`.
 * @param string $phone Phone number
 * @param string $first_name Contact's first name
 * @param string $last_name Contact's last name
 * @param Type\TextWithEntities|null $note
 */
final readonly class InputPhoneContact implements \Bazzastyle\BazzaUserBot\Tl\Type\InputContact
{
    use ConstructorTrait;

    public const TL = 'inputPhoneContact';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $client_id,
        public string $phone,
        public string $first_name,
        public string $last_name,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $note = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            client_id: (int) ($data['client_id'] ?? 0),
            phone: (string) ($data['phone'] ?? ''),
            first_name: (string) ($data['first_name'] ?? ''),
            last_name: (string) ($data['last_name'] ?? ''),
            note: isset($data['note']) ? Hydrator::object($data['note'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
        );
    }
}
