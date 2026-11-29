<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The user's offline status.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userStatusOffline.html
 *
 * @param int $was_online Time the user was last seen online
 */
final readonly class UserStatusOffline implements \Bazzastyle\BazzaUserBot\Tl\Type\UserStatus
{
    use ConstructorTrait;

    public const TL = 'userStatusOffline';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $was_online,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            was_online: (int) ($data['was_online'] ?? 0),
        );
    }
}
