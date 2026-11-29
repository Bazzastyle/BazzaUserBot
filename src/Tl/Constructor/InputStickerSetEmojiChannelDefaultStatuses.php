<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Default custom emoji status stickerset for channel statuses
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputStickerSetEmojiChannelDefaultStatuses.html
 */
final readonly class InputStickerSetEmojiChannelDefaultStatuses implements \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet
{
    use ConstructorTrait;

    public const TL = 'inputStickerSetEmojiChannelDefaultStatuses';
    public const FLAG_TRUE = [];

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        unset($data);
        return new self();
    }
}
