<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incomplete list of dialogs with messages and auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.dialogsSlice.html
 *
 * @param int $count Total number of dialogs
 * @param list<Type\Dialog> $dialogs List of dialogs
 * @param list<Type\Message> $messages List of last messages from dialogs
 * @param list<Type\Chat> $chats List of chats mentioned in dialogs
 * @param list<Type\User> $users List of users mentioned in messages and chats
 * @param list<Type\ForumTopic>|null $topics
 */
final readonly class DialogsSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\Dialogs
{
    use ConstructorTrait;

    public const TL = 'messages.dialogsSlice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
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
            count: (int) ($data['count'] ?? 0),
            dialogs: Hydrator::list($data['dialogs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Dialog::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            topics: isset($data['topics']) ? Hydrator::list($data['topics'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
