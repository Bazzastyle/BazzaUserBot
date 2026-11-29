<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Admin
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelParticipantAdmin.html
 *
 * @param int $user_id Admin user ID
 * @param int $promoted_by User that promoted the user to admin
 * @param int $date When did the user join
 * @param Type\ChatAdminRights $admin_rights Admin [rights](https://core.telegram.org/api/rights)
 * @param bool $can_edit Can this admin promote other admins with the same permissions?
 * @param bool $self Is this the current user
 * @param int|null $inviter_id User that invited the admin to the channel/group
 * @param string|null $rank The role (rank) of the admin in the group: just an arbitrary string,
 *     `admin` by default
 */
final readonly class ChannelParticipantAdmin implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelParticipant
{
    use ConstructorTrait;

    public const TL = 'channelParticipantAdmin';
    public const FLAG_TRUE = ['can_edit', 'self'];

    public function __construct(
        public int $user_id,
        public int $promoted_by,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $admin_rights,
        public bool $can_edit = false,
        public bool $self = false,
        public ?int $inviter_id = null,
        public ?string $rank = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            promoted_by: (int) ($data['promoted_by'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            admin_rights: Hydrator::object($data['admin_rights'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class),
            can_edit: (bool) ($data['can_edit'] ?? false),
            self: (bool) ($data['self'] ?? false),
            inviter_id: isset($data['inviter_id']) ? (int) $data['inviter_id'] : null,
            rank: isset($data['rank']) ? (string) $data['rank'] : null,
        );
    }
}
