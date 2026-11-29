<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified bot commands will only be valid in all private chats with users.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botCommandScopeUsers.html
 */
final readonly class BotCommandScopeUsers implements \Bazzastyle\BazzaUserBot\Tl\Type\BotCommandScope
{
    use ConstructorTrait;

    public const TL = 'botCommandScopeUsers';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
