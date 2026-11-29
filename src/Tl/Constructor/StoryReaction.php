<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * How a certain peer reacted to a story
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyReaction.html
 *
 * @param Type\Peer $peer_id The peer
 * @param int $date Reaction date
 * @param Type\Reaction $reaction The reaction
 */
final readonly class StoryReaction implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryReaction
{
    use ConstructorTrait;

    public const TL = 'storyReaction';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            reaction: Hydrator::object($data['reaction'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class),
        );
    }
}
