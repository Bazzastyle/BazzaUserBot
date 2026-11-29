<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Reaction and view counters for a story
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.storyViewsList.html
 *
 * @param int $count Total number of results that can be fetched
 * @param int $views_count Total number of story views
 * @param int $forwards_count Total number of story forwards/reposts
 * @param int $reactions_count Number of reactions that were added to the story
 * @param list<Type\StoryView> $views Story view date and reaction information
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param string|null $next_offset Offset for pagination
 */
final readonly class StoryViewsList implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryViewsList
{
    use ConstructorTrait;

    public const TL = 'stories.storyViewsList';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public int $views_count,
        public int $forwards_count,
        public int $reactions_count,
        public array $views,
        public array $chats,
        public array $users,
        public ?string $next_offset = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            views_count: (int) ($data['views_count'] ?? 0),
            forwards_count: (int) ($data['forwards_count'] ?? 0),
            reactions_count: (int) ($data['reactions_count'] ?? 0),
            views: Hydrator::list($data['views'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StoryView::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
