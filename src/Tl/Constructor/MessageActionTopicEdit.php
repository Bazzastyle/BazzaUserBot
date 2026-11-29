<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Forum topic information was edited.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageActionTopicEdit.html
 *
 * @param string|null $title New topic title.
 * @param int|null $icon_emoji_id ID of the new [custom
 *     emoji](https://core.telegram.org/api/custom-emoji) used as topic
 *     icon, or if it was removed.
 * @param bool|null $closed Whether the topic was opened or closed.
 * @param bool|null $hidden Whether the topic was hidden or unhidden (only valid for the "General"
 *     topic, `id=1`).
 */
final readonly class MessageActionTopicEdit implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageAction
{
    use ConstructorTrait;

    public const TL = 'messageActionTopicEdit';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?string $title = null,
        public ?int $icon_emoji_id = null,
        public ?bool $closed = null,
        public ?bool $hidden = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            title: isset($data['title']) ? (string) $data['title'] : null,
            icon_emoji_id: isset($data['icon_emoji_id']) ? (int) $data['icon_emoji_id'] : null,
            closed: isset($data['closed']) ? (bool) $data['closed'] : null,
            hidden: isset($data['hidden']) ? (bool) $data['hidden'] : null,
        );
    }
}
