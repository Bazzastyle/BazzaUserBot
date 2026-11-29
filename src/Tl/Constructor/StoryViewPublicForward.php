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
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyViewPublicForward.html
 *
 * @param Type\Message $message The message with the forwarded story.
 * @param bool $blocked Whether we have [completely blocked](https://core.telegram.org/api/block)
 *     this user, including from viewing more of our stories.
 * @param bool $blocked_my_stories_from Whether we have
 *     [blocked](https://core.telegram.org/api/block) this user
 *     from viewing more of our stories.
 */
final readonly class StoryViewPublicForward implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryView
{
    use ConstructorTrait;

    public const TL = 'storyViewPublicForward';
    public const FLAG_TRUE = ['blocked', 'blocked_my_stories_from'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
        public bool $blocked = false,
        public bool $blocked_my_stories_from = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            blocked: (bool) ($data['blocked'] ?? false),
            blocked_my_stories_from: (bool) ($data['blocked_my_stories_from'] ?? false),
        );
    }
}
