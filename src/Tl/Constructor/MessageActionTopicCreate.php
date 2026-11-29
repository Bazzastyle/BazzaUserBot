<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A forum topic was created.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionTopicCreate.html
 *
 * @param string $title Topic name.
 * @param int $icon_color If no custom emoji icon is specified, specifies the color of the fallback
 *     topic icon (RGB), one of `0x6FB9F0`, `0xFFD67E`, `0xCB86DB`, `0x8EEE98`,
 *     `0xFF93B2`, or `0xFB6F5F`.
 * @param bool $title_missing
 * @param int|null $icon_emoji_id ID of the [custom
 *     emoji](https://core.telegram.org/api/custom-emoji) used as topic
 *     icon.
 */
final readonly class MessageActionTopicCreate implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionTopicCreate';
    public const FLAG_TRUE = ['title_missing'];

    public function __construct(
        public string $title,
        public int $icon_color,
        public bool $title_missing = false,
        public ?int $icon_emoji_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            icon_color: (int) ($data['icon_color'] ?? 0),
            title_missing: (bool) ($data['title_missing'] ?? false),
            icon_emoji_id: isset($data['icon_emoji_id']) ? (int) $data['icon_emoji_id'] : null,
        );
    }
}
