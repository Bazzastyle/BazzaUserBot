<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about all installed stickers hasn't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.allStickersNotModified.html
 */
final readonly class AllStickersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AllStickers
{
    use ConstructorTrait;

    public const TL = 'messages.allStickersNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
