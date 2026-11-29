<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full list of occurred events.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.difference.html
 *
 * @param list<Type\Message> $new_messages List of new messages
 * @param list<Type\EncryptedMessage> $new_encrypted_messages List of new encrypted secret chat
 *     messages
 * @param list<Type\Update> $other_updates List of updates
 * @param list<Type\Chat> $chats List of chats mentioned in events
 * @param list<Type\User> $users List of users mentioned in events
 * @param Type\Updates\State $state Current state
 * @param list<Type\ForumTopic>|null $topics
 */
final readonly class Difference implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\Difference
{
    use ConstructorTrait;

    public const TL = 'updates.difference';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $new_messages,
        public array $new_encrypted_messages,
        public array $other_updates,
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
            new_messages: Hydrator::list($data['new_messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            new_encrypted_messages: Hydrator::list($data['new_encrypted_messages'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\EncryptedMessage::class),
            other_updates: Hydrator::list($data['other_updates'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Update::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
            state: Hydrator::object($data['state'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State::class),
            topics: isset($data['topics']) ? Hydrator::list($data['topics'], \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic::class) : null,
        );
    }
}
