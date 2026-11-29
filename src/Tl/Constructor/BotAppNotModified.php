<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Bot app info hasn't changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/botAppNotModified.html
 */
final readonly class BotAppNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\BotApp
{
    use ConstructorTrait;

    public const TL = 'botAppNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
