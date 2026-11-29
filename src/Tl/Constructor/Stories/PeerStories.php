<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Active story list of a specific peer.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.peerStories.html
 *
 * @param Type\PeerStories $stories Stories
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 */
final readonly class PeerStories implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\PeerStories
{
    use ConstructorTrait;

    public const TL = 'stories.peerStories';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerStories $stories,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stories: Hydrator::object($data['stories'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerStories::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
