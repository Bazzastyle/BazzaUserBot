<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Placeholder bot menu button never returned to users: see the docs for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botMenuButtonDefault.html
 */
final readonly class BotMenuButtonDefault implements \Bazzastyle\BazzaUserBot\Tl\Type\BotMenuButton
{
    use ConstructorTrait;

    public const TL = 'botMenuButtonDefault';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
