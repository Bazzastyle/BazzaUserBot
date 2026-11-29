<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * List of stories
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.stories.html
 *
 * @param int $count Total number of stories that can be fetched
 * @param list<Type\StoryItem> $stories Stories
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param list<int>|null $pinned_to_top IDs of pinned stories.
 */
final readonly class Stories implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\Stories
{
    use ConstructorTrait;

    public const TL = 'stories.stories';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $stories,
        public array $chats,
        public array $users,
        public ?array $pinned_to_top = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            stories: Hydrator::list($data['stories'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StoryItem::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            pinned_to_top: isset($data['pinned_to_top']) ? Hydrator::deep($data['pinned_to_top']) : null,
        );
    }
}
