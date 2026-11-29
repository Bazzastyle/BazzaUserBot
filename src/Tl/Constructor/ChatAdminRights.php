<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the rights of an admin in a channel/supergroup.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatAdminRights.html
 *
 * @param bool $change_info If set, allows the admin to modify the description of the
 *     [channel/supergroup](https://core.telegram.org/api/channel)
 * @param bool $post_messages If set, allows the admin to post messages in the
 *     [channel](https://core.telegram.org/api/channel)
 * @param bool $edit_messages If set, allows the admin to also edit messages from other admins in
 *     the [channel](https://core.telegram.org/api/channel)
 * @param bool $delete_messages If set, allows the admin to also delete messages from other admins
 *     in the [channel](https://core.telegram.org/api/channel)
 * @param bool $ban_users If set, allows the admin to ban users from the
 *     [channel/supergroup](https://core.telegram.org/api/channel)
 * @param bool $invite_users If set, allows the admin to invite users in the
 *     [channel/supergroup](https://core.telegram.org/api/channel)
 * @param bool $pin_messages If set, allows the admin to pin messages in the
 *     [channel/supergroup](https://core.telegram.org/api/channel)
 * @param bool $add_admins If set, allows the admin to add other admins with the same (or more
 *     limited) permissions in the
 *     [channel/supergroup](https://core.telegram.org/api/channel)
 * @param bool $anonymous Whether this admin is anonymous
 * @param bool $manage_call If set, allows the admin to change group call/livestream settings
 * @param bool $other Set this flag if none of the other flags are set, but you still want the user
 *     to be an admin: if this or any of the other flags are set, the admin can get
 *     the chat [admin log](https://core.telegram.org/api/recent-actions), get [chat
 *     statistics](https://core.telegram.org/api/stats), get [message statistics in
 *     channels](https://core.telegram.org/api/stats), get channel members, see
 *     anonymous administrators in supergroups and ignore slow mode.
 * @param bool $manage_topics If set, allows the admin to create, delete or modify [forum topics
 *     »](https://core.telegram.org/api/forum#forum-topics).
 * @param bool $post_stories If set, allows the admin to post
 *     [stories](https://core.telegram.org/api/stories) as the
 *     [channel](https://core.telegram.org/api/channel).
 * @param bool $edit_stories If set, allows the admin to edit
 *     [stories](https://core.telegram.org/api/stories) posted by the other
 *     admins of the [channel](https://core.telegram.org/api/channel).
 * @param bool $delete_stories If set, allows the admin to delete
 *     [stories](https://core.telegram.org/api/stories) posted by the other
 *     admins of the [channel](https://core.telegram.org/api/channel).
 * @param bool $manage_direct_messages If set, allows the admin to manage the [direct messages
 *     monoforum »](https://core.telegram.org/api/monoforum) and
 *     [decline suggested posts
 *     »](https://core.telegram.org/api/suggested-posts).
 * @param bool $manage_ranks
 * @param bool $manage_linked_peers
 * @param bool $manage_welcome_messages
 */
final readonly class ChatAdminRights implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights
{
    use ConstructorTrait;

    public const TL = 'chatAdminRights';
    public const FLAG_TRUE = ['change_info', 'post_messages', 'edit_messages', 'delete_messages', 'ban_users', 'invite_users', 'pin_messages', 'add_admins', 'anonymous', 'manage_call', 'other', 'manage_topics', 'post_stories', 'edit_stories', 'delete_stories', 'manage_direct_messages', 'manage_ranks', 'manage_linked_peers', 'manage_welcome_messages'];

    public function __construct(
        public bool $change_info = false,
        public bool $post_messages = false,
        public bool $edit_messages = false,
        public bool $delete_messages = false,
        public bool $ban_users = false,
        public bool $invite_users = false,
        public bool $pin_messages = false,
        public bool $add_admins = false,
        public bool $anonymous = false,
        public bool $manage_call = false,
        public bool $other = false,
        public bool $manage_topics = false,
        public bool $post_stories = false,
        public bool $edit_stories = false,
        public bool $delete_stories = false,
        public bool $manage_direct_messages = false,
        public bool $manage_ranks = false,
        public bool $manage_linked_peers = false,
        public bool $manage_welcome_messages = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            change_info: (bool) ($data['change_info'] ?? false),
            post_messages: (bool) ($data['post_messages'] ?? false),
            edit_messages: (bool) ($data['edit_messages'] ?? false),
            delete_messages: (bool) ($data['delete_messages'] ?? false),
            ban_users: (bool) ($data['ban_users'] ?? false),
            invite_users: (bool) ($data['invite_users'] ?? false),
            pin_messages: (bool) ($data['pin_messages'] ?? false),
            add_admins: (bool) ($data['add_admins'] ?? false),
            anonymous: (bool) ($data['anonymous'] ?? false),
            manage_call: (bool) ($data['manage_call'] ?? false),
            other: (bool) ($data['other'] ?? false),
            manage_topics: (bool) ($data['manage_topics'] ?? false),
            post_stories: (bool) ($data['post_stories'] ?? false),
            edit_stories: (bool) ($data['edit_stories'] ?? false),
            delete_stories: (bool) ($data['delete_stories'] ?? false),
            manage_direct_messages: (bool) ($data['manage_direct_messages'] ?? false),
            manage_ranks: (bool) ($data['manage_ranks'] ?? false),
            manage_linked_peers: (bool) ($data['manage_linked_peers'] ?? false),
            manage_welcome_messages: (bool) ($data['manage_welcome_messages'] ?? false),
        );
    }
}
