<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about a group.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chat.html
 *
 * @param int $id ID of the group, see [here »](https://core.telegram.org/api/peers#peer-id) for
 *     more info and the available ID range.
 * @param string $title Title
 * @param Type\ChatPhoto $photo Chat photo
 * @param int $participants_count Participant count
 * @param int $date Date of creation of the group
 * @param int $version Used in basic groups to reorder updates and make sure that all of them were
 *     received.
 * @param bool $creator Whether the current user is the creator of the group
 * @param bool $left Whether the current user has left the group
 * @param bool $deactivated Whether the group was [migrated](https://core.telegram.org/api/channel)
 * @param bool $call_active Whether a group call is currently active
 * @param bool $call_not_empty Whether there's anyone in the group call
 * @param bool $noforwards Whether this group is
 *     [protected](https://telegram.org/blog/protected-content-delete-by-date-and-more),
 *     thus does not allow forwarding messages from it
 * @param Type\InputChannel|null $migrated_to Means this chat was
 *     [upgraded](https://core.telegram.org/api/channel) to a
 *     supergroup
 * @param Type\ChatAdminRights|null $admin_rights [Admin
 *     rights](https://core.telegram.org/api/rights) of
 *     the user in the group
 * @param Type\ChatBannedRights|null $default_banned_rights [Default banned
 *     rights](https://core.telegram.org/api/rights)
 *     of all users in the group
 */
final readonly class Chat implements \Bazzastyle\BazzaUserBot\Tl\Type\Chat
{
    use ConstructorTrait;

    public const TL = 'chat';
    public const FLAG_TRUE = ['creator', 'left', 'deactivated', 'call_active', 'call_not_empty', 'noforwards'];

    public function __construct(
        public int $id,
        public string $title,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto $photo,
        public int $participants_count,
        public int $date,
        public int $version,
        public bool $creator = false,
        public bool $left = false,
        public bool $deactivated = false,
        public bool $call_active = false,
        public bool $call_not_empty = false,
        public bool $noforwards = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputChannel $migrated_to = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $admin_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $default_banned_rights = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto::class),
            participants_count: (int) ($data['participants_count'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            version: (int) ($data['version'] ?? 0),
            creator: (bool) ($data['creator'] ?? false),
            left: (bool) ($data['left'] ?? false),
            deactivated: (bool) ($data['deactivated'] ?? false),
            call_active: (bool) ($data['call_active'] ?? false),
            call_not_empty: (bool) ($data['call_not_empty'] ?? false),
            noforwards: (bool) ($data['noforwards'] ?? false),
            migrated_to: isset($data['migrated_to']) ? Hydrator::object($data['migrated_to'], \Bazzastyle\BazzaUserBot\Tl\Type\InputChannel::class) : null,
            admin_rights: isset($data['admin_rights']) ? Hydrator::object($data['admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
            default_banned_rights: isset($data['default_banned_rights']) ? Hydrator::object($data['default_banned_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class) : null,
        );
    }
}
