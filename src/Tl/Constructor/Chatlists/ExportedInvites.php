<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Chatlists;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about multiple chat folder deep links ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatlists.exportedInvites.html
 *
 * @param list<Type\ExportedChatlistInvite> $invites The [chat folder deep links
 *     »](https://core.telegram.org/api/links#chat-folder-links).
 * @param list<Type\Chat> $chats Related chat information
 * @param list<Type\User> $users Related user information
 */
final readonly class ExportedInvites implements \Bazzastyle\BazzaUserBot\Tl\Type\Chatlists\ExportedInvites
{
    use ConstructorTrait;

    public const TL = 'chatlists.exportedInvites';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $invites,
        public array $chats,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            invites: Hydrator::list($data['invites'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatlistInvite::class),
            chats: Hydrator::list($data['chats'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\Chat::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
