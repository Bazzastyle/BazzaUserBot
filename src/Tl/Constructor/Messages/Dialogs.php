<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full list of chats with messages and auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.dialogs.html
 *
 * @param list<Type\Dialog> $dialogs List of chats
 * @param list<Type\Message> $messages List of last messages from each chat
 * @param list<Type\Chat> $chats List of groups mentioned in the chats
 * @param list<Type\User> $users List of users mentioned in messages and groups
 * @param list<Type\ForumTopic>|null $topics
 */
final readonly class Dialogs implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Dialogs
{
    use ConstructorTrait;

    public const TL = 'messages.dialogs';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $dialogs,
        public array $messages,
        public array $chats,
        public array $users,
        public ?array $topics = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dialogs: Hydrator::list($data['dialogs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Dialog::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            topics: isset($data['topics']) ? Hydrator::list($data['topics'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
