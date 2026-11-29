<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Phone book contact
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaContact.html
 *
 * @param string $phone_number Phone number
 * @param string $first_name Contact's first name
 * @param string $last_name Contact's last name
 * @param string $vcard Contact vcard
 */
final readonly class InputMediaContact implements \Bazzastyle\BazzaUserBot\Tl\Type\InputMedia
{
    use ConstructorTrait;

    public const TL = 'inputMediaContact';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone_number,
        public string $first_name,
        public string $last_name,
        public string $vcard,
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
        );
    }
}
