<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A contact of the current user that is registered in the system.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/contact.html
 *
 * @param int $user_id User identifier
 * @param bool $mutual Current user is in the user's contact list
 */
final readonly class Contact implements \Bazzastyle\BazzaUserBot\Tl\Type\Contact
{
    use ConstructorTrait;

    public const TL = 'contact';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public bool $mutual,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            mutual: (bool) ($data['mutual'] ?? false),
        );
    }
}
