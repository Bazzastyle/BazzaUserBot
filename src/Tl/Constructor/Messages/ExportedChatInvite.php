<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a chat invite
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.exportedChatInvite.html
 *
 * @param Type\ExportedChatInvite $invite Info about the chat invite
 * @param list<Type\User> $users Mentioned users
 */
final readonly class ExportedChatInvite implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvite
{
    use ConstructorTrait;

    public const TL = 'messages.exportedChatInvite';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $invite,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            invite: Hydrator::object($data['invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
