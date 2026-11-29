<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A story found using global story search ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/foundStory.html
 *
 * @param Type\Peer $peer The peer that posted the story.
 * @param Type\StoryItem $story The story.
 */
final readonly class FoundStory implements \Bazzastyle\BazzaUserBot\Tl\Type\FoundStory
{
    use ConstructorTrait;

    public const TL = 'foundStory';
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
