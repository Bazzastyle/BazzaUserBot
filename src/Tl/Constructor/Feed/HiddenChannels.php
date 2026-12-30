<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.hiddenChannels attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.hiddenChannels.html
 *
 * @param int $count
 * @param list<Type\Feed\HiddenChannel> $items
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 * @param string $next_offset
 */
final readonly class HiddenChannels implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\HiddenChannels
{
    use ConstructorTrait;

    public const TL = 'feed.hiddenChannels';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $items,
        public array $chats,
        public array $users,
        public string $next_offset,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            items: Hydrator::list($data['items'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Feed\HiddenChannel::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            next_offset: (string) ($data['next_offset'] ?? ''),
        );
    }
}
