<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Online status: last seen last month
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userStatusLastMonth.html
 *
 * @param bool $by_me If set, the exact user status of this user is actually available to us, but to
 *     view it we must first purchase a
 *     [Premium](https://core.telegram.org/api/premium) subscription, or allow this
 *     user to see *our* exact last online status. See [here
 *     »](https://docs.madelineproto.xyz/API_docs/constructors/privacyKeyStatusTimestamp.html)
 *     for more info.
 */
final readonly class UserStatusLastMonth implements \Bazzastyle\BazzaUserBot\Tl\Type\UserStatus
{
    use ConstructorTrait;

    public const TL = 'userStatusLastMonth';
    public const FLAG_TRUE = ['by_me'];

    public function __construct(
        public bool $by_me = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            by_me: (bool) ($data['by_me'] ?? false),
        );
    }
}
