<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The list of custom emojis hasn't changed.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiListNotModified.html
 */
final readonly class EmojiListNotModified implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiList
{
    use ConstructorTrait;

    public const TL = 'emojiListNotModified';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
