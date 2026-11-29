<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Default custom emoji stickerset for forum topic icons
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetEmojiDefaultTopicIcons.html
 */
final readonly class InputStickerSetEmojiDefaultTopicIcons implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetEmojiDefaultTopicIcons';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
