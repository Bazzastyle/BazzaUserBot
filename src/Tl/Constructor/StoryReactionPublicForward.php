<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A certain peer has forwarded the story as a message to a public chat or channel.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyReactionPublicForward.html
 *
 * @param Type\Message $message The message with the forwarded story.
 */
final readonly class StoryReactionPublicForward implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryReaction
{
    use ConstructorTrait;

    public const TL = 'storyReactionPublicForward';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
        );
    }
}
