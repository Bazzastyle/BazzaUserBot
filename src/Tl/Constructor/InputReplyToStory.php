<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Reply to a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputReplyToStory.html
 *
 * @param Type\InputPeer $peer Sender of the story
 * @param int $story_id ID of the story to reply to.
 */
final readonly class InputReplyToStory implements \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo
{
    use ConstructorTrait;

    public const TL = 'inputReplyToStory';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $peer,
        public int $story_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
            story_id: (int) ($data['story_id'] ?? 0),
        );
    }
}
