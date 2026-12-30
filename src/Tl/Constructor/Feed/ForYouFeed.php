<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.forYouFeed attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.forYouFeed.html
 *
 * @param list<Type\FeedItem> $items
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 * @param int|null $recommendation_id
 */
final readonly class ForYouFeed implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\ForYouFeed
{
    use ConstructorTrait;

    public const TL = 'feed.forYouFeed';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $items,
        public array $chats,
        public array $users,
        public ?int $recommendation_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            items: Hydrator::list($data['items'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\FeedItem::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            recommendation_id: isset($data['recommendation_id']) ? (int) $data['recommendation_id'] : null,
        );
    }
}
