<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Aggregated view and reaction information of a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/storyViews.html
 *
 * @param int $views_count View counter of the story
 * @param bool $has_viewers If set, indicates that the viewers list is currently viewable, and was
 *     not yet deleted because the story has expired while the user didn't have
 *     a [Premium](https://core.telegram.org/api/premium) account.
 * @param int|null $forwards_count Forward counter of the story
 * @param list<Type\ReactionCount>|null $reactions All reactions sent to this story
 * @param int|null $reactions_count Number of reactions added to the story
 * @param list<int>|null $recent_viewers User IDs of some recent viewers of the story
 */
final readonly class StoryViews implements \Bazzastyle\BazzaUserBot\Tl\Type\StoryViews
{
    use ConstructorTrait;

    public const TL = 'storyViews';
    public const FLAG_TRUE = ['has_viewers'];

    public function __construct(
        public int $views_count,
        public bool $has_viewers = false,
        public ?int $forwards_count = null,
        public ?array $reactions = null,
        public ?int $reactions_count = null,
        public ?array $recent_viewers = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            views_count: (int) ($data['views_count'] ?? 0),
            has_viewers: (bool) ($data['has_viewers'] ?? false),
            forwards_count: isset($data['forwards_count']) ? (int) $data['forwards_count'] : null,
            reactions: isset($data['reactions']) ? Hydrator::list($data['reactions'], \Bazzastyle\BazzaUserBot\Tl\Type\ReactionCount::class) : null,
            reactions_count: isset($data['reactions_count']) ? (int) $data['reactions_count'] : null,
            recent_viewers: isset($data['recent_viewers']) ? Hydrator::deep($data['recent_viewers']) : null,
        );
    }
}
