<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a reply to a story
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageReplyStoryHeader.html
 *
 * @param Type\Peer $peer Sender of the story.
 * @param int $story_id Story ID
 */
final readonly class MessageReplyStoryHeader implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader
{
    use ConstructorTrait;

    public const TL = 'messageReplyStoryHeader';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $story_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            story_id: (int) ($data['story_id'] ?? 0),
        );
    }
}
