<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates we reacted to a story ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateSentStoryReaction.html
 *
 * @param Type\Peer $peer The peer that sent the story
 * @param int $story_id ID of the story we reacted to
 * @param Type\Reaction $reaction The reaction that was sent
 */
final readonly class UpdateSentStoryReaction implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateSentStoryReaction';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $story_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            story_id: (int) ($data['story_id'] ?? 0),
            reaction: Hydrator::object($data['reaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
        );
    }
}
