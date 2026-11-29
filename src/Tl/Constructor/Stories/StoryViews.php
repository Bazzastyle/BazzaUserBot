<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Reaction and view counters for a list of stories
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.storyViews.html
 *
 * @param list<Type\StoryViews> $views View date and reaction information of multiple stories
 * @param list<Type\User> $users Mentioned users
 */
final readonly class StoryViews implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryViews
{
    use ConstructorTrait;

    public const TL = 'stories.storyViews';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $views,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            views: Hydrator::list($data['views'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StoryViews::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
