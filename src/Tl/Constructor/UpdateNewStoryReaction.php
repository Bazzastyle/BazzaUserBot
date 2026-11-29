<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a new reaction to a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateNewStoryReaction.html
 *
 * @param int $story_id [Story ID](https://core.telegram.org/api/stories).
 * @param Type\Peer $peer The peer where the story was posted.
 * @param Type\Reaction $reaction The [reaction](https://core.telegram.org/api/reactions).
 */
final readonly class UpdateNewStoryReaction implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateNewStoryReaction';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $story_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            story_id: (int) ($data['story_id'] ?? 0),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            reaction: Hydrator::object($data['reaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
        );
    }
}
