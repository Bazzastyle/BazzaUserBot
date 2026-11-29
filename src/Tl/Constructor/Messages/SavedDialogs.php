<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents some saved message dialogs ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.savedDialogs.html
 *
 * @param list<Type\SavedDialog> $dialogs [Saved message dialogs
 *     »](https://core.telegram.org/api/saved-messages).
 * @param list<Type\Message> $messages List of last messages from each saved dialog
 * @param list<Type\Chat> $chats Mentioned chats
 * @param list<Type\User> $users Mentioned users
 */
final readonly class SavedDialogs implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\SavedDialogs
{
    use ConstructorTrait;

    public const TL = 'messages.savedDialogs';
    public const FLAG_TRUE = [];

    public function __construct(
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
            dialogs: Hydrator::list($data['dialogs'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\SavedDialog::class),
            messages: Hydrator::list($data['messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
