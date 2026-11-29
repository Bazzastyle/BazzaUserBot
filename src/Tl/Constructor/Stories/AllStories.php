<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full list of active (or active and hidden) stories.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.allStories.html
 *
 * @param int $count Total number of active (or active and hidden) stories
 * @param string $state State to use for pagination
 * @param list<Type\PeerStories> $peer_stories Stories
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 * @param Type\StoriesStealthMode $stealth_mode Current [stealth
 *     mode](https://core.telegram.org/api/stories#stealth-mode)
 *     information
 * @param bool $has_more Whether more results can be fetched as [described here
 *     »](https://core.telegram.org/api/stories#watching-stories).
 */
final readonly class AllStories implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\AllStories
{
    use ConstructorTrait;

    public const TL = 'stories.allStories';
    public const FLAG_TRUE = ['has_more'];

    public function __construct(
        public int $count,
        public string $state,
        public array $peer_stories,
        public array $chats,
        public array $users,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StoriesStealthMode $stealth_mode,
        public bool $has_more = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            state: (string) ($data['state'] ?? ''),
            peer_stories: Hydrator::list($data['peer_stories'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PeerStories::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            stealth_mode: Hydrator::object($data['stealth_mode'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StoriesStealthMode::class),
            has_more: (bool) ($data['has_more'] ?? false),
        );
    }
}
