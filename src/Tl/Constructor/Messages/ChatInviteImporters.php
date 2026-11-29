<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about the users that joined the chat using a specific chat invite
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.chatInviteImporters.html
 *
 * @param int $count Number of users that joined
 * @param list<Type\ChatInviteImporter> $importers The users that joined
 * @param list<Type\User> $users The users that joined
 */
final readonly class ChatInviteImporters implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ChatInviteImporters
{
    use ConstructorTrait;

    public const TL = 'messages.chatInviteImporters';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $importers,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            importers: Hydrator::list($data['importers'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ChatInviteImporter::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
