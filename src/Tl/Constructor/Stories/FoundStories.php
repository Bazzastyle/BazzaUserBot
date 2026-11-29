<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Stories found using global story search ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.foundStories.html
 *
 * @param int $count Total number of results found for the query.
 * @param list<Type\FoundStory> $stories Matching stories.
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param string|null $next_offset Offset used to fetch the next page, if not set this is the final
 *     page.
 */
final readonly class FoundStories implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\FoundStories
{
    use ConstructorTrait;

    public const TL = 'stories.foundStories';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $stories,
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
            stories: Hydrator::list($data['stories'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\FoundStory::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: isset($data['next_offset']) ? (string) $data['next_offset'] : null,
        );
    }
}
