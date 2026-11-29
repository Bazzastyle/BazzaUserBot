<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified bot commands will be valid only for chat administrators, in all groups and
 *     supergroups.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botCommandScopeChatAdmins.html
 */
final readonly class BotCommandScopeChatAdmins implements \Bazzastyle\BazzaUserBot\Tl\Type\BotCommandScope
{
    use ConstructorTrait;

    public const TL = 'botCommandScopeChatAdmins';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
