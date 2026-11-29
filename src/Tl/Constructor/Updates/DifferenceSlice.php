<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incomplete list of occurred events.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.differenceSlice.html
 *
 * @param list<Type\Message> $new_messages List of new messages
 * @param list<Type\EncryptedMessage> $new_encrypted_messages New messages from the [encrypted event
 *     sequence](https://core.telegram.org/api/updates)
 * @param list<Type\Update> $other_updates List of updates
 * @param list<Type\Chat> $chats List of chats mentioned in events
 * @param list<Type\User> $users List of users mentioned in events
 * @param Type\Updates\State $intermediate_state Intermediary state
 * @param list<Type\ForumTopic>|null $topics
 */
final readonly class DifferenceSlice implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\Difference
{
    use ConstructorTrait;

    public const TL = 'updates.differenceSlice';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $new_messages,
        public array $new_encrypted_messages,
        public array $other_updates,
        public array $chats,
        public array $users,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State $intermediate_state,
        public ?array $topics = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            new_messages: Hydrator::list($data['new_messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            new_encrypted_messages: Hydrator::list($data['new_encrypted_messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedMessage::class),
            other_updates: Hydrator::list($data['other_updates'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Update::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            intermediate_state: Hydrator::object($data['intermediate_state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State::class),
            topics: isset($data['topics']) ? Hydrator::list($data['topics'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
