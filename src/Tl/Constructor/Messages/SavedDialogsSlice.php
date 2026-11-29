<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incomplete list of saved message dialogs » with messages and auxiliary data.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.savedDialogsSlice.html
 *
 * @param int $count Total number of saved message dialogs
 * @param list<Type\SavedDialog> $dialogs List of saved message dialogs
 * @param list<Type\Message> $messages List of last messages from dialogs
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 */
final readonly class SavedDialogsSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs
{
    use ConstructorTrait;

    public const TL = 'messages.savedDialogsSlice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $dialogs,
        public array $messages,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            dialogs: Hydrator::list($data['dialogs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SavedDialog::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
