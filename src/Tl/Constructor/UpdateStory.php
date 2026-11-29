<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A new story was posted.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateStory.html
 *
 * @param Type\Peer $peer ID of the poster.
 * @param Type\StoryItem $story The story that was posted.
 */
final readonly class UpdateStory implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateStory';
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
