<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * User status has not been set yet.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userStatusEmpty.html
 */
final readonly class UserStatusEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\UserStatus
{
    use ConstructorTrait;

    public const TL = 'userStatusEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
