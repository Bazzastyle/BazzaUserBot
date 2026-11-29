<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel/supergroup info
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channel.html
 *
 * @param int $id ID of the channel, see [here »](https://core.telegram.org/api/peers#peer-id) for
 *     more info and the available ID range.
 * @param string $title Title
 * @param Type\ChatPhoto $photo Profile photo
 * @param int $date Date when the user joined the supergroup/channel, or if the user isn't a member,
 *     its creation date
 * @param bool $creator Whether the current user is the creator of this channel
 * @param bool $left Whether the current user has left or is not a member of this channel
 * @param bool $broadcast Is this a channel?
 * @param bool $verified Is this channel verified by telegram?
 * @param bool $megagroup Is this a supergroup? Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $restricted Whether viewing/writing in this channel for a reason (see
 *     `restriction_reason`)
 * @param bool $signatures Whether signatures are enabled (channels)
 * @param bool $min See [min](https://core.telegram.org/api/min)
 * @param bool $scam This channel/supergroup is probably a scam Changes to this flag should
 *     invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $has_link Whether this channel has a linked [discussion group
 *     »](https://core.telegram.org/api/discussion) (or this supergroup is a
 *     channel's discussion group). The actual ID of the linked channel/supergroup
 *     is contained in
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html).`linked_chat_id`.
 *     Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $has_geo Whether this chanel has a geoposition
 * @param bool $slowmode_enabled Whether slow mode is enabled for groups to prevent flood in chat.
 *     Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for
 *     more info.
 * @param bool $call_active Whether a group call or livestream is currently active
 * @param bool $call_not_empty Whether there's anyone in the group call or livestream
 * @param bool $fake If set, this [supergroup/channel](https://core.telegram.org/api/channel) was
 *     reported by many users as a fake or scam: be careful when interacting with it.
 *     Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $gigagroup Whether this [supergroup](https://core.telegram.org/api/channel) is a
 *     gigagroup Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $noforwards Whether this channel or group is
 *     [protected](https://telegram.org/blog/protected-content-delete-by-date-and-more),
 *     thus does not allow forwarding messages from it
 * @param bool $join_to_send Whether a user needs to join the supergroup before they can send
 *     messages: can be false only for [discussion groups
 *     »](https://core.telegram.org/api/discussion), toggle using
 *     [channels.toggleJoinToSend](https://docs.madelineproto.xyz/API_docs/methods/channels.toggleJoinToSend.html)
 *     Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more
 *     info.
 * @param bool $join_request Whether a user's join request will have to be [approved by
 *     administrators](https://core.telegram.org/api/invites#join-requests),
 *     toggle using
 *     [channels.toggleJoinToSend](https://docs.madelineproto.xyz/API_docs/methods/channels.toggleJoinRequest.html)
 *     Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more
 *     info.
 * @param bool $forum Whether this supergroup is a [forum](https://core.telegram.org/api/forum).
 *     Changes to this flag should invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $stories_hidden
 * @param bool $stories_hidden_min
 * @param bool $stories_unavailable
 * @param bool $signature_profiles
 * @param bool $autotranslation
 * @param bool $broadcast_messages_allowed
 * @param bool $monoforum
 * @param bool $forum_tabs
 * @param bool $in_news
 * @param bool $forum_sidebar
 * @param int|null $access_hash Access hash, see [here
 *     »](https://core.telegram.org/api/peers#access-hash) for more info
 * @param string|null $username Main active username.
 * @param list<Type\RestrictionReason>|null $restriction_reason Contains the reason why access to
 *     this channel must be restricted.
 *     Changes to this flag should
 *     invalidate the local
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html)
 *     cache for this channel/supergroup
 *     ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database)
 *     for more info.
 * @param Type\ChatAdminRights|null $admin_rights Admin rights of the user in this channel (see
 *     [rights](https://core.telegram.org/api/rights))
 * @param Type\ChatBannedRights|null $banned_rights Banned rights of the user in this channel (see
 *     [rights](https://core.telegram.org/api/rights))
 * @param Type\ChatBannedRights|null $default_banned_rights Default chat rights (see
 *     [rights](https://core.telegram.org/api/rights))
 * @param int|null $participants_count Participant count
 * @param list<Type\Username>|null $usernames
 * @param Type\RecentStory|null $stories_max_id
 * @param Type\PeerColor|null $color
 * @param Type\PeerColor|null $profile_color
 * @param Type\EmojiStatus|null $emoji_status
 * @param int|null $level
 * @param int|null $subscription_until_date
 * @param int|null $bot_verification_icon
 * @param int|null $send_paid_messages_stars
 * @param int|null $linked_monoforum_id
 * @param int|null $linked_community_id
 * @param int|null $pinned_msg_id
 */
final readonly class Channel implements \Bazzastyle\BazzaUserBot\Tl\Type\Chat
{
    use ConstructorTrait;

    public const TL = 'channel';
    public const FLAG_TRUE = ['creator', 'left', 'broadcast', 'verified', 'megagroup', 'restricted', 'signatures', 'min', 'scam', 'has_link', 'has_geo', 'slowmode_enabled', 'call_active', 'call_not_empty', 'fake', 'gigagroup', 'noforwards', 'join_to_send', 'join_request', 'forum', 'stories_hidden', 'stories_hidden_min', 'stories_unavailable', 'signature_profiles', 'autotranslation', 'broadcast_messages_allowed', 'monoforum', 'forum_tabs', 'in_news', 'forum_sidebar'];

    public function __construct(
        public int $id,
        public string $title,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto $photo,
        public int $date,
        public bool $creator = false,
        public bool $left = false,
        public bool $broadcast = false,
        public bool $verified = false,
        public bool $megagroup = false,
        public bool $restricted = false,
        public bool $signatures = false,
        public bool $min = false,
        public bool $scam = false,
        public bool $has_link = false,
        public bool $has_geo = false,
        public bool $slowmode_enabled = false,
        public bool $call_active = false,
        public bool $call_not_empty = false,
        public bool $fake = false,
        public bool $gigagroup = false,
        public bool $noforwards = false,
        public bool $join_to_send = false,
        public bool $join_request = false,
        public bool $forum = false,
        public bool $stories_hidden = false,
        public bool $stories_hidden_min = false,
        public bool $stories_unavailable = false,
        public bool $signature_profiles = false,
        public bool $autotranslation = false,
        public bool $broadcast_messages_allowed = false,
        public bool $monoforum = false,
        public bool $forum_tabs = false,
        public bool $in_news = false,
        public bool $forum_sidebar = false,
        public ?int $access_hash = null,
        public ?string $username = null,
        public ?array $restriction_reason = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $admin_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $banned_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights $default_banned_rights = null,
        public ?int $participants_count = null,
        public ?array $usernames = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\RecentStory $stories_max_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $color = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $profile_color = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus $emoji_status = null,
        public ?int $level = null,
        public ?int $subscription_until_date = null,
        public ?int $bot_verification_icon = null,
        public ?int $send_paid_messages_stars = null,
        public ?int $linked_monoforum_id = null,
        public ?int $linked_community_id = null,
        public ?int $pinned_msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            title: (string) ($data['title'] ?? ''),
            photo: Hydrator::object($data['photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatPhoto::class),
            date: (int) ($data['date'] ?? 0),
            creator: (bool) ($data['creator'] ?? false),
            left: (bool) ($data['left'] ?? false),
            broadcast: (bool) ($data['broadcast'] ?? false),
            verified: (bool) ($data['verified'] ?? false),
            megagroup: (bool) ($data['megagroup'] ?? false),
            restricted: (bool) ($data['restricted'] ?? false),
            signatures: (bool) ($data['signatures'] ?? false),
            min: (bool) ($data['min'] ?? false),
            scam: (bool) ($data['scam'] ?? false),
            has_link: (bool) ($data['has_link'] ?? false),
            has_geo: (bool) ($data['has_geo'] ?? false),
            slowmode_enabled: (bool) ($data['slowmode_enabled'] ?? false),
            call_active: (bool) ($data['call_active'] ?? false),
            call_not_empty: (bool) ($data['call_not_empty'] ?? false),
            fake: (bool) ($data['fake'] ?? false),
            gigagroup: (bool) ($data['gigagroup'] ?? false),
            noforwards: (bool) ($data['noforwards'] ?? false),
            join_to_send: (bool) ($data['join_to_send'] ?? false),
            join_request: (bool) ($data['join_request'] ?? false),
            forum: (bool) ($data['forum'] ?? false),
            stories_hidden: (bool) ($data['stories_hidden'] ?? false),
            stories_hidden_min: (bool) ($data['stories_hidden_min'] ?? false),
            stories_unavailable: (bool) ($data['stories_unavailable'] ?? false),
            signature_profiles: (bool) ($data['signature_profiles'] ?? false),
            autotranslation: (bool) ($data['autotranslation'] ?? false),
            broadcast_messages_allowed: (bool) ($data['broadcast_messages_allowed'] ?? false),
            monoforum: (bool) ($data['monoforum'] ?? false),
            forum_tabs: (bool) ($data['forum_tabs'] ?? false),
            in_news: (bool) ($data['in_news'] ?? false),
            forum_sidebar: (bool) ($data['forum_sidebar'] ?? false),
            access_hash: isset($data['access_hash']) ? (int) $data['access_hash'] : null,
            username: isset($data['username']) ? (string) $data['username'] : null,
            restriction_reason: isset($data['restriction_reason']) ? Hydrator::list($data['restriction_reason'], \Bazzastyle\BazzaUserBot\Tl\Type\RestrictionReason::class) : null,
            admin_rights: isset($data['admin_rights']) ? Hydrator::object($data['admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
            banned_rights: isset($data['banned_rights']) ? Hydrator::object($data['banned_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class) : null,
            default_banned_rights: isset($data['default_banned_rights']) ? Hydrator::object($data['default_banned_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatBannedRights::class) : null,
            participants_count: isset($data['participants_count']) ? (int) $data['participants_count'] : null,
            usernames: isset($data['usernames']) ? Hydrator::list($data['usernames'], \Bazzastyle\BazzaUserBot\Tl\Type\Username::class) : null,
            stories_max_id: isset($data['stories_max_id']) ? Hydrator::object($data['stories_max_id'], \Bazzastyle\BazzaUserBot\Tl\Type\RecentStory::class) : null,
            color: isset($data['color']) ? Hydrator::object($data['color'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class) : null,
            profile_color: isset($data['profile_color']) ? Hydrator::object($data['profile_color'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class) : null,
            emoji_status: isset($data['emoji_status']) ? Hydrator::object($data['emoji_status'], \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus::class) : null,
            level: isset($data['level']) ? (int) $data['level'] : null,
            subscription_until_date: isset($data['subscription_until_date']) ? (int) $data['subscription_until_date'] : null,
            bot_verification_icon: isset($data['bot_verification_icon']) ? (int) $data['bot_verification_icon'] : null,
            send_paid_messages_stars: isset($data['send_paid_messages_stars']) ? (int) $data['send_paid_messages_stars'] : null,
            linked_monoforum_id: isset($data['linked_monoforum_id']) ? (int) $data['linked_monoforum_id'] : null,
            linked_community_id: isset($data['linked_community_id']) ? (int) $data['linked_community_id'] : null,
            pinned_msg_id: isset($data['pinned_msg_id']) ? (int) $data['pinned_msg_id'] : null,
        );
    }
}
