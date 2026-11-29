<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * View, forward counter + info about replies
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.messageViews.html
 *
 * @param list<Type\MessageViews> $views View, forward counter + info about replies
 * @param list<Type\Chat> $chats Chats mentioned in constructor
 * @param list<Type\User> $users Users mentioned in constructor
 */
final readonly class MessageViews implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\MessageViews
{
    use ConstructorTrait;

    public const TL = 'messages.messageViews';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $views,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            views: Hydrator::list($data['views'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\MessageViews::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
