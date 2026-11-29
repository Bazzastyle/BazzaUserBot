<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about chat invites exported by a certain admin.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.exportedChatInvites.html
 *
 * @param int $count Number of invites exported by the admin
 * @param list<Type\ExportedChatInvite> $invites Exported invites
 * @param list<Type\User> $users Info about the admin
 */
final readonly class ExportedChatInvites implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\ExportedChatInvites
{
    use ConstructorTrait;

    public const TL = 'messages.exportedChatInvites';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count,
        public array $invites,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count: (int) ($data['count'] ?? 0),
            invites: Hydrator::list($data['invites'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
