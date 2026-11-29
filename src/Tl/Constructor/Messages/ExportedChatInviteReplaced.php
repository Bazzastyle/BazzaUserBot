<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The specified chat invite was replaced with another one
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.exportedChatInviteReplaced.html
 *
 * @param Type\ExportedChatInvite $invite The replaced chat invite
 * @param Type\ExportedChatInvite $new_invite The invite that replaces the previous invite
 * @param list<Type\User> $users Mentioned users
 */
final readonly class ExportedChatInviteReplaced implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvite
{
    use ConstructorTrait;

    public const TL = 'messages.exportedChatInviteReplaced';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $invite,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $new_invite,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            invite: Hydrator::object($data['invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            new_invite: Hydrator::object($data['new_invite'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
