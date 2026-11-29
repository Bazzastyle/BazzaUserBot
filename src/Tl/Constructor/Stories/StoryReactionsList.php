<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of peers that reacted to or intercated with a specific story
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.storyReactionsList.html
 *
 * @param int $count Total number of reactions matching query
 * @param list<Type\StoryReaction> $reactions List of peers that reacted to or interacted with a
 *     specific story
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param string|null $next_offset If set, indicates the next offset to use to load more results by
 *     invoking
 *     [stories.getStoryReactionsList](https://docs.madelineproto.xyz/API_docs/methods/stories.getStoryReactionsList.html).
 */
final readonly class StoryReactionsList implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\StoryReactionsList
{
    use ConstructorTrait;

    public const TL = 'stories.storyReactionsList';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $reactions,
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
            reactions: Hydrator::list($data['reactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StoryReaction::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
