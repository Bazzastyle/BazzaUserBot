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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyReactionPublicRepost.html
 *
 * @param Type\Peer $peer_id The peer that reposted the story.
 * @param Type\StoryItem $story The reposted story.
 */
final readonly class StoryReactionPublicRepost implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryReaction
{
    use ConstructorTrait;

    public const TL = 'storyReactionPublicRepost';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem $story,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            story: Hydrator::object($data['story'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem::class),
        );
    }
}
