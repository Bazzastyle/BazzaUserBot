<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Generic animation stickerset containing animations to play when reacting to messages using a
 *     normal emoji without a custom animation
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetEmojiGenericAnimations.html
 */
final readonly class InputStickerSetEmojiGenericAnimations implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetEmojiGenericAnimations';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
