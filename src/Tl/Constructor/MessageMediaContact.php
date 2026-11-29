<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Attached contact.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaContact.html
 *
 * @param string $phone_number Phone number
 * @param string $first_name Contact's first name
 * @param string $last_name Contact's last name
 * @param string $vcard VCARD of contact
 * @param int $user_id User identifier or `0`, if the user with the given phone number is not
 *     registered
 */
final readonly class MessageMediaContact implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaContact';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone_number,
        public string $first_name,
        public string $last_name,
        public string $vcard,
        public int $user_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone_number: (string) ($data['phone_number'] ?? ''),
            first_name: (string) ($data['first_name'] ?? ''),
            last_name: (string) ($data['last_name'] ?? ''),
            vcard: (string) ($data['vcard'] ?? ''),
            user_id: (int) ($data['user_id'] ?? 0),
        );
    }
}
