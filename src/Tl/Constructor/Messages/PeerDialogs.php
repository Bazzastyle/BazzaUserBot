<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Dialog info of multiple peers
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.peerDialogs.html
 *
 * @param list<Type\Dialog> $dialogs Dialog info
 * @param list<Type\Message> $messages Messages mentioned in dialog info
 * @param list<Type\Chat> $chats Chats
 * @param list<Type\User> $users Users
 * @param Type\Updates\State $state Current [update state of
 *     dialog](https://core.telegram.org/api/updates)
 * @param list<Type\ForumTopic>|null $topics
 */
final readonly class PeerDialogs implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\PeerDialogs
{
    use ConstructorTrait;

    public const TL = 'messages.peerDialogs';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $dialogs,
        public array $messages,
        public array $chats,
        public array $users,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State $state,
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
            state: Hydrator::object($data['state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State::class),
            topics: isset($data['topics']) ? Hydrator::list($data['topics'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
