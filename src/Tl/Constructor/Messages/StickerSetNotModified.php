<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The stickerset hasn't changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.stickerSetNotModified.html
 */
final readonly class StickerSetNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\StickerSet
{
    use ConstructorTrait;

    public const TL = 'messages.stickerSetNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
