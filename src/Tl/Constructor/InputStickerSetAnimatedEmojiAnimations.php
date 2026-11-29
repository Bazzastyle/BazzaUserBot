<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Animated emoji reaction stickerset (contains animations to play when a user clicks on a given
 *     animated emoji)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetAnimatedEmojiAnimations.html
 */
final readonly class InputStickerSetAnimatedEmojiAnimations implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetAnimatedEmojiAnimations';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
