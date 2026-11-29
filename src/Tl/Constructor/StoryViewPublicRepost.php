<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A certain peer has reposted the story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyViewPublicRepost.html
 *
 * @param Type\Peer $peer_id The peer that reposted the story.
 * @param Type\StoryItem $story The reposted story.
 * @param bool $blocked Whether we have [completely blocked](https://core.telegram.org/api/block)
 *     this user, including from viewing more of our stories.
 * @param bool $blocked_my_stories_from Whether we have
 *     [blocked](https://core.telegram.org/api/block) this user
 *     from viewing more of our stories.
 */
final readonly class StoryViewPublicRepost implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryView
{
    use ConstructorTrait;

    public const TL = 'storyViewPublicRepost';
    public const FLAG_TRUE = ['blocked', 'blocked_my_stories_from'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem $story,
        public bool $blocked = false,
        public bool $blocked_my_stories_from = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            story: Hydrator::object($data['story'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem::class),
            blocked: (bool) ($data['blocked'] ?? false),
            blocked_my_stories_from: (bool) ($data['blocked_my_stories_from'] ?? false),
        );
    }
}
