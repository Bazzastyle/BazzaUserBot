<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A set of sponsored messages associated to a channel
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.sponsoredMessages.html
 *
 * @param list<Type\SponsoredMessage> $messages Sponsored messages
 * @param list<Type\Chat> $chats Chats mentioned in the sponsored messages
 * @param list<Type\User> $users Users mentioned in the sponsored messages
 * @param int|null $posts_between If set, specifies the minimum number of messages between shown
 *     sponsored messages; otherwise, only one sponsored message must be
 *     shown after all ordinary messages.
 * @param int|null $start_delay For [sponsored messages to show on channel videos
 *     »](https://core.telegram.org/api/sponsored-messages#getting-sponsored-video-advertisements),
 *     the number of seconds to wait before showing the first ad.
 * @param int|null $between_delay For [sponsored messages to show on channel videos
 *     »](https://core.telegram.org/api/sponsored-messages#getting-sponsored-video-advertisements),
 *     the number of seconds to wait after the previous ad is hidden,
 *     before showing the next ad.
 * @param int|null $first_after_posts
 */
final readonly class SponsoredMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SponsoredMessages
{
    use ConstructorTrait;

    public const TL = 'messages.sponsoredMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $messages,
        public array $chats,
        public array $users,
        public ?int $posts_between = null,
        public ?int $start_delay = null,
        public ?int $between_delay = null,
        public ?int $first_after_posts = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SponsoredMessage::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            posts_between: isset($data['posts_between']) ? (int) $data['posts_between'] : null,
            start_delay: isset($data['start_delay']) ? (int) $data['start_delay'] : null,
            between_delay: isset($data['between_delay']) ? (int) $data['between_delay'] : null,
            first_after_posts: isset($data['first_after_posts']) ? (int) $data['first_after_posts'] : null,
        );
    }
}
