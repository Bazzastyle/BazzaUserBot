<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a forward of a story as a repost by a public channel.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/publicForwardStory.html
 *
 * @param Type\Peer $peer The channel that reposted the story.
 * @param Type\StoryItem $story The reposted story (may be different from the original story).
 */
final readonly class PublicForwardStory implements \Bazzastyle\BazzaUserBot\Tl\Type\PublicForward
{
    use ConstructorTrait;

    public const TL = 'publicForwardStory';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem $story,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            story: Hydrator::object($data['story'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem::class),
        );
    }
}
