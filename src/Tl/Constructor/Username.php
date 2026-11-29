<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains information about a username.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/username.html
 *
 * @param string $username The username.
 * @param bool $editable Whether the username is editable, meaning it wasn't bought on
 *     [fragment](https://fragment.com).
 * @param bool $active Whether the username is active.
 * @param bool $deletable
 * @param bool $expired
 */
final readonly class Username implements \Bazzastyle\BazzaUserBot\Tl\Type\Username
{
    use ConstructorTrait;

    public const TL = 'username';
    public const FLAG_TRUE = ['editable', 'active', 'deletable', 'expired'];

    public function __construct(
        public string $username,
        public bool $editable = false,
        public bool $active = false,
        public bool $deletable = false,
        public bool $expired = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            username: (string) ($data['username'] ?? ''),
            editable: (bool) ($data['editable'] ?? false),
            active: (bool) ($data['active'] ?? false),
            deletable: (bool) ($data['deletable'] ?? false),
            expired: (bool) ($data['expired'] ?? false),
        );
    }
}
