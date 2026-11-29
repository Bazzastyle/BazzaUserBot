<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Online status of the user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userStatusOnline.html
 *
 * @param int $expires Time to expiration of the current online status
 */
final readonly class UserStatusOnline implements \Bazzastyle\BazzaUserBot\Tl\Type\UserStatus
{
    use ConstructorTrait;

    public const TL = 'userStatusOnline';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $expires,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            expires: (int) ($data['expires'] ?? 0),
        );
    }
}
