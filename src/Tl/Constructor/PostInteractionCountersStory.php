<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Interaction counters for a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/postInteractionCountersStory.html
 *
 * @param int $story_id Story ID
 * @param int $views Number of views
 * @param int $forwards Number of forwards and reposts to public chats and channels
 * @param int $reactions Number of reactions
 */
final readonly class PostInteractionCountersStory implements \Bazzastyle\BazzaUserBot\Tl\Type\PostInteractionCounters
{
    use ConstructorTrait;

    public const TL = 'postInteractionCountersStory';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $story_id,
        public int $views,
        public int $forwards,
        public int $reactions,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            story_id: (int) ($data['story_id'] ?? 0),
            views: (int) ($data['views'] ?? 0),
            forwards: (int) ($data['forwards'] ?? 0),
            reactions: (int) ($data['reactions'] ?? 0),
        );
    }
}
