<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Bot menu button that opens the bot command list when clicked.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botMenuButtonCommands.html
 */
final readonly class BotMenuButtonCommands implements \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton
{
    use ConstructorTrait;

    public const TL = 'botMenuButtonCommands';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
