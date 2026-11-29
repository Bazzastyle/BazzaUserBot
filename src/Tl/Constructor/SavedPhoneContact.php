<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Saved contact
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/savedPhoneContact.html
 *
 * @param string $phone Phone number
 * @param string $first_name First name
 * @param string $last_name Last name
 * @param int $date Date added
 */
final readonly class SavedPhoneContact implements \Bazzastyle\BazzaUserBot\Tl\Type\SavedContact
{
    use ConstructorTrait;

    public const TL = 'savedPhoneContact';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $phone,
        public string $first_name,
        public string $last_name,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            phone: (string) ($data['phone'] ?? ''),
            first_name: (string) ($data['first_name'] ?? ''),
            last_name: (string) ($data['last_name'] ?? ''),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
