<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Help;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Internal use
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/help.userInfoEmpty.html
 */
final readonly class UserInfoEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\Help\UserInfo
{
    use ConstructorTrait;

    public const TL = 'help.userInfoEmpty';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
