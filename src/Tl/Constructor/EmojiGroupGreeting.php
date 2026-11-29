<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents an emoji category, that should be moved to the top of the list when choosing a sticker
 *     for a business introduction
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/emojiGroupGreeting.html
 *
 * @param string $title Category name, i.e. "Animals", "Flags", "Faces" and so on...
 * @param int $icon_emoji_id A single custom emoji used as preview for the category.
 * @param list<string> $emoticons A list of UTF-8 emojis, matching the category.
 */
final readonly class EmojiGroupGreeting implements \Bazzastyle\BazzaUserBot\Tl\Type\EmojiGroup
{
    use ConstructorTrait;

    public const TL = 'emojiGroupGreeting';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $title,
        public int $icon_emoji_id,
        public array $emoticons,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            icon_emoji_id: (int) ($data['icon_emoji_id'] ?? 0),
            emoticons: (array) Hydrator::deep($data['emoticons'] ?? []),
        );
    }
}
