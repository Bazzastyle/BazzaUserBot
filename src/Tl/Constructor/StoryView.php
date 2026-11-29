<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Story view date and reaction information
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyView.html
 *
 * @param int $user_id The user that viewed the story
 * @param int $date When did the user view the story
 * @param bool $blocked Whether we have [completely blocked](https://core.telegram.org/api/block)
 *     this user, including from viewing more of our stories.
 * @param bool $blocked_my_stories_from Whether we have
 *     [blocked](https://core.telegram.org/api/block) this user
 *     from viewing more of our stories.
 * @param Type\Reaction|null $reaction If present, contains the reaction that the user left on the
 *     story
 */
final readonly class StoryView implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryView
{
    use ConstructorTrait;

    public const TL = 'storyView';
    public const FLAG_TRUE = ['blocked', 'blocked_my_stories_from'];

    public function __construct(
        public int $user_id,
        public int $date,
        public bool $blocked = false,
        public bool $blocked_my_stories_from = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reaction = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            blocked: (bool) ($data['blocked'] ?? false),
            blocked_my_stories_from: (bool) ($data['blocked_my_stories_from'] ?? false),
            reaction: isset($data['reaction']) ? Hydrator::object($data['reaction'], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class) : null,
        );
    }
}
