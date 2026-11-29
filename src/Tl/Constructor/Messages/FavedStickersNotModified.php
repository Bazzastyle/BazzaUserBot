<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * No new favorited stickers were found
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.favedStickersNotModified.html
 */
final readonly class FavedStickersNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\FavedStickers
{
    use ConstructorTrait;

    public const TL = 'messages.favedStickersNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
