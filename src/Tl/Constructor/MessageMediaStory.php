<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a forwarded story or a story mention.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageMediaStory.html
 *
 * @param Type\Peer $peer Peer that posted the story.
 * @param int $id Story ID
 * @param bool $via_mention If set, indicates that this someone has mentioned us in this story (i.e.
 *     by tagging us in the description) or vice versa, we have mentioned the
 *     other peer (if the message is outgoing).
 * @param Type\StoryItem|null $story The story itself, if absent fetch it using
 *     [stories.getStoriesByID](https://docs.madelineproto.xyz/API_docs/methods/stories.getStoriesByID.html)
 *     and the `peer`/`id` parameters specified above.
 */
final readonly class MessageMediaStory implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia
{
    use ConstructorTrait;

    public const TL = 'messageMediaStory';
    public const FLAG_TRUE = ['via_mention'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $id,
        public bool $via_mention = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StoryItem $story = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            id: (int) ($data['id'] ?? 0),
            via_mention: (bool) ($data['via_mention'] ?? false),
            story: isset($data['story']) ? Hydrator::object($data['story'], \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem::class) : null,
        );
    }
}
