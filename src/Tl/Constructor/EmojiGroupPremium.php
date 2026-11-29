<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An emoji category, used to select all Premium-only stickers (i.e. those with a Premium effect
 *     »)/Premium-only custom emojis (i.e. those where the documentAttributeCustomEmoji.free flag is
 *     not set)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiGroupPremium.html
 *
 * @param string $title Category name, i.e. "Animals", "Flags", "Faces" and so on...
 * @param int $icon_emoji_id A single custom emoji used as preview for the category.
 */
final readonly class EmojiGroupPremium implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiGroup
{
    use ConstructorTrait;

    public const TL = 'emojiGroupPremium';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public int $icon_emoji_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            icon_emoji_id: (int) ($data['icon_emoji_id'] ?? 0),
        );
    }
}
