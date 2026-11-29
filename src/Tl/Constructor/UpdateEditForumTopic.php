<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * updateEditForumTopic attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateEditForumTopic.html
 *
 * @param Type\Peer $peer
 * @param int $topic_id
 * @param string|null $title
 * @param int|null $icon_emoji_id
 * @param bool|null $closed
 * @param bool|null $hidden
 */
final readonly class UpdateEditForumTopic implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateEditForumTopic';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $topic_id,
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
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            topic_id: (int) ($data['topic_id'] ?? 0),
            title: isset($data['title']) ? (string) $data['title'] : null,
            icon_emoji_id: isset($data['icon_emoji_id']) ? (int) $data['icon_emoji_id'] : null,
            closed: isset($data['closed']) ? (bool) $data['closed'] : null,
            hidden: isset($data['hidden']) ? (bool) $data['hidden'] : null,
        );
    }
}
