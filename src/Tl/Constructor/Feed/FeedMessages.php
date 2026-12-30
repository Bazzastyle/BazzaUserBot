<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Feed;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * feed.feedMessages attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/feed.feedMessages.html
 *
 * @param Type\FeedSettings $settings
 * @param list<Type\Message> $messages
 * @param list<Type\Chat> $chats
 * @param list<Type\User> $users
 * @param Type\FeedPosition|null $max_position
 * @param Type\FeedPosition|null $min_position
 * @param Type\FeedPosition|null $read_max_position
 */
final readonly class FeedMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Feed\FeedMessages
{
    use ConstructorTrait;

    public const TL = 'feed.feedMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings $settings,
        public array $messages,
        public array $chats,
        public array $users,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition $max_position = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition $min_position = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition $read_max_position = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            settings: Hydrator::object($data['settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\FeedSettings::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            max_position: isset($data['max_position']) ? Hydrator::object($data['max_position'], \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition::class) : null,
            min_position: isset($data['min_position']) ? Hydrator::object($data['min_position'], \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition::class) : null,
            read_max_position: isset($data['read_max_position']) ? Hydrator::object($data['read_max_position'], \Bazzastyle\BazzaUserBot\Tl\Type\FeedPosition::class) : null,
        );
    }
}
