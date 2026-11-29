<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full info about a channel, supergroup or gigagroup.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html
 *
 * @param int $id ID of the channel
 * @param string $about Info about the channel
 * @param int $read_inbox_max_id Position up to which all incoming messages are read.
 * @param int $read_outbox_max_id Position up to which all outgoing messages are read.
 * @param int $unread_count Count of unread messages
 * @param Type\Photo $chat_photo Channel picture
 * @param Type\PeerNotifySettings $notify_settings Notification settings
 * @param list<Type\BotInfo> $bot_info Info about bots in the channel/supergroup
 * @param int $pts Latest [PTS](https://core.telegram.org/api/updates) for this channel
 * @param bool $can_view_participants Can we view the participant list?
 * @param bool $can_set_username Can we set the channel's username?
 * @param bool $can_set_stickers Can we
 *     [associate](https://docs.madelineproto.xyz/API_docs/methods/channels.setStickers.html)
 *     a stickerpack to the supergroup?
 * @param bool $hidden_prehistory Is the history before we joined hidden to us?
 * @param bool $can_set_location Can we set the geolocation of this group (for geogroups)
 * @param bool $has_scheduled Whether scheduled messages are available
 * @param bool $can_view_stats Can the user view [channel/supergroup
 *     statistics](https://core.telegram.org/api/stats)
 * @param bool $blocked Whether any anonymous admin of this supergroup was blocked: if set, you
 *     won't receive messages from anonymous group admins in [discussion replies
 *     via @replies](https://core.telegram.org/api/discussion)
 * @param bool $can_delete_channel
 * @param bool $antispam
 * @param bool $participants_hidden
 * @param bool $translations_disabled
 * @param bool $stories_pinned_available
 * @param bool $view_forum_as_messages
 * @param bool $restricted_sponsored
 * @param bool $can_view_revenue
 * @param bool $paid_media_allowed
 * @param bool $can_view_stars_revenue
 * @param bool $paid_reactions_available
 * @param bool $stargifts_available
 * @param bool $paid_messages_available
 * @param bool $has_welcome_messages
 * @param int|null $participants_count Number of participants of the channel
 * @param int|null $admins_count Number of channel admins
 * @param int|null $kicked_count Number of users [kicked](https://core.telegram.org/api/rights) from
 *     the channel
 * @param int|null $banned_count Number of users [banned](https://core.telegram.org/api/rights) from
 *     the channel
 * @param int|null $online_count Number of users currently online
 * @param Type\ExportedChatInvite|null $exported_invite Invite link
 * @param int|null $migrated_from_chat_id The chat ID from which this group was
 *     [migrated](https://core.telegram.org/api/channel)
 * @param int|null $migrated_from_max_id The message ID in the original chat at which this group was
 *     [migrated](https://core.telegram.org/api/channel)
 * @param int|null $pinned_msg_id Message ID of the last [pinned
 *     message](https://core.telegram.org/api/pin)
 * @param Type\StickerSet|null $stickerset Associated stickerset
 * @param int|null $available_min_id Identifier of a maximum unavailable message in a channel due to
 *     hidden history.
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 * @param int|null $linked_chat_id ID of the linked [discussion
 *     chat](https://core.telegram.org/api/discussion) for channels (and
 *     vice versa, the ID of the linked channel for discussion chats).
 * @param Type\ChannelLocation|null $location Location of the geogroup
 * @param int|null $slowmode_seconds If specified, users in supergroups will only be able to send
 *     one message every `slowmode_seconds` seconds
 * @param int|null $slowmode_next_send_date Indicates when the user will be allowed to send another
 *     message in the supergroup (unixtime)
 * @param int|null $stats_dc If set, specifies the DC to use for fetching channel statistics
 * @param Type\InputGroupCall|null $call Livestream or group call information
 * @param int|null $ttl_period Time-To-Live of messages in this channel or supergroup
 * @param list<string>|null $pending_suggestions A list of [suggested
 *     actions](https://core.telegram.org/api/config#suggestions)
 *     for the supergroup admin, [see here for more info
 *     »](https://core.telegram.org/api/config#suggestions).
 * @param Type\Peer|null $groupcall_default_join_as When using
 *     [phone.getGroupCallJoinAs](https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCallJoinAs.html)
 *     to get a list of peers that can be used to join
 *     a group call, this field indicates the peer that
 *     should be selected by default.
 * @param string|null $theme_emoticon Emoji representing a specific chat theme
 * @param int|null $requests_pending Pending [join requests
 *     »](https://core.telegram.org/api/invites#join-requests)
 * @param list<int>|null $recent_requesters IDs of users who requested to join recently
 * @param Type\Peer|null $default_send_as Default peer used for sending messages to this channel
 * @param Type\ChatReactions|null $available_reactions Allowed [message reactions
 *     »](https://core.telegram.org/api/reactions)
 * @param int|null $reactions_limit
 * @param Type\PeerStories|null $stories
 * @param Type\WallPaper|null $wallpaper
 * @param int|null $boosts_applied
 * @param int|null $boosts_unrestrict
 * @param Type\StickerSet|null $emojiset
 * @param Type\BotVerification|null $bot_verification
 * @param int|null $stargifts_count
 * @param int|null $send_paid_messages_stars
 * @param Type\ProfileTab|null $main_tab
 * @param int|null $guard_bot_id
 * @param Type\ShareTheme|null $share_theme
 */
final readonly class ChannelFull implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatFull
{
    use ConstructorTrait;

    public const TL = 'channelFull';
    public const FLAG_TRUE = ['can_view_participants', 'can_set_username', 'can_set_stickers', 'hidden_prehistory', 'can_set_location', 'has_scheduled', 'can_view_stats', 'blocked', 'can_delete_channel', 'antispam', 'participants_hidden', 'translations_disabled', 'stories_pinned_available', 'view_forum_as_messages', 'restricted_sponsored', 'can_view_revenue', 'paid_media_allowed', 'can_view_stars_revenue', 'paid_reactions_available', 'stargifts_available', 'paid_messages_available', 'has_welcome_messages'];

    public function __construct(
        public int $id,
        public string $about,
        public int $read_inbox_max_id,
        public int $read_outbox_max_id,
        public int $unread_count,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Photo $chat_photo,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings,
        public array $bot_info,
        public int $pts,
        public bool $can_view_participants = false,
        public bool $can_set_username = false,
        public bool $can_set_stickers = false,
        public bool $hidden_prehistory = false,
        public bool $can_set_location = false,
        public bool $has_scheduled = false,
        public bool $can_view_stats = false,
        public bool $blocked = false,
        public bool $can_delete_channel = false,
        public bool $antispam = false,
        public bool $participants_hidden = false,
        public bool $translations_disabled = false,
        public bool $stories_pinned_available = false,
        public bool $view_forum_as_messages = false,
        public bool $restricted_sponsored = false,
        public bool $can_view_revenue = false,
        public bool $paid_media_allowed = false,
        public bool $can_view_stars_revenue = false,
        public bool $paid_reactions_available = false,
        public bool $stargifts_available = false,
        public bool $paid_messages_available = false,
        public bool $has_welcome_messages = false,
        public ?int $participants_count = null,
        public ?int $admins_count = null,
        public ?int $kicked_count = null,
        public ?int $banned_count = null,
        public ?int $online_count = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $exported_invite = null,
        public ?int $migrated_from_chat_id = null,
        public ?int $migrated_from_max_id = null,
        public ?int $pinned_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StickerSet $stickerset = null,
        public ?int $available_min_id = null,
        public ?int $folder_id = null,
        public ?int $linked_chat_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChannelLocation $location = null,
        public ?int $slowmode_seconds = null,
        public ?int $slowmode_next_send_date = null,
        public ?int $stats_dc = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call = null,
        public ?int $ttl_period = null,
        public ?array $pending_suggestions = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $groupcall_default_join_as = null,
        public ?string $theme_emoticon = null,
        public ?int $requests_pending = null,
        public ?array $recent_requesters = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $default_send_as = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions $available_reactions = null,
        public ?int $reactions_limit = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerStories $stories = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WallPaper $wallpaper = null,
        public ?int $boosts_applied = null,
        public ?int $boosts_unrestrict = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StickerSet $emojiset = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotVerification $bot_verification = null,
        public ?int $stargifts_count = null,
        public ?int $send_paid_messages_stars = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab $main_tab = null,
        public ?int $guard_bot_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme $share_theme = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            about: (string) ($data['about'] ?? ''),
            read_inbox_max_id: (int) ($data['read_inbox_max_id'] ?? 0),
            read_outbox_max_id: (int) ($data['read_outbox_max_id'] ?? 0),
            unread_count: (int) ($data['unread_count'] ?? 0),
            chat_photo: Hydrator::object($data['chat_photo'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class),
            notify_settings: Hydrator::object($data['notify_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class),
            bot_info: Hydrator::list($data['bot_info'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\BotInfo::class),
            pts: (int) ($data['pts'] ?? 0),
            can_view_participants: (bool) ($data['can_view_participants'] ?? false),
            can_set_username: (bool) ($data['can_set_username'] ?? false),
            can_set_stickers: (bool) ($data['can_set_stickers'] ?? false),
            hidden_prehistory: (bool) ($data['hidden_prehistory'] ?? false),
            can_set_location: (bool) ($data['can_set_location'] ?? false),
            has_scheduled: (bool) ($data['has_scheduled'] ?? false),
            can_view_stats: (bool) ($data['can_view_stats'] ?? false),
            blocked: (bool) ($data['blocked'] ?? false),
            can_delete_channel: (bool) ($data['can_delete_channel'] ?? false),
            antispam: (bool) ($data['antispam'] ?? false),
            participants_hidden: (bool) ($data['participants_hidden'] ?? false),
            translations_disabled: (bool) ($data['translations_disabled'] ?? false),
            stories_pinned_available: (bool) ($data['stories_pinned_available'] ?? false),
            view_forum_as_messages: (bool) ($data['view_forum_as_messages'] ?? false),
            restricted_sponsored: (bool) ($data['restricted_sponsored'] ?? false),
            can_view_revenue: (bool) ($data['can_view_revenue'] ?? false),
            paid_media_allowed: (bool) ($data['paid_media_allowed'] ?? false),
            can_view_stars_revenue: (bool) ($data['can_view_stars_revenue'] ?? false),
            paid_reactions_available: (bool) ($data['paid_reactions_available'] ?? false),
            stargifts_available: (bool) ($data['stargifts_available'] ?? false),
            paid_messages_available: (bool) ($data['paid_messages_available'] ?? false),
            has_welcome_messages: (bool) ($data['has_welcome_messages'] ?? false),
            participants_count: isset($data['participants_count']) ? (int) $data['participants_count'] : null,
            admins_count: isset($data['admins_count']) ? (int) $data['admins_count'] : null,
            kicked_count: isset($data['kicked_count']) ? (int) $data['kicked_count'] : null,
            banned_count: isset($data['banned_count']) ? (int) $data['banned_count'] : null,
            online_count: isset($data['online_count']) ? (int) $data['online_count'] : null,
            exported_invite: isset($data['exported_invite']) ? Hydrator::object($data['exported_invite'], \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class) : null,
            migrated_from_chat_id: isset($data['migrated_from_chat_id']) ? (int) $data['migrated_from_chat_id'] : null,
            migrated_from_max_id: isset($data['migrated_from_max_id']) ? (int) $data['migrated_from_max_id'] : null,
            pinned_msg_id: isset($data['pinned_msg_id']) ? (int) $data['pinned_msg_id'] : null,
            stickerset: isset($data['stickerset']) ? Hydrator::object($data['stickerset'], \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet::class) : null,
            available_min_id: isset($data['available_min_id']) ? (int) $data['available_min_id'] : null,
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
            linked_chat_id: isset($data['linked_chat_id']) ? (int) $data['linked_chat_id'] : null,
            location: isset($data['location']) ? Hydrator::object($data['location'], \Bazzastyle\BazzaUserBot\Tl\Type\ChannelLocation::class) : null,
            slowmode_seconds: isset($data['slowmode_seconds']) ? (int) $data['slowmode_seconds'] : null,
            slowmode_next_send_date: isset($data['slowmode_next_send_date']) ? (int) $data['slowmode_next_send_date'] : null,
            stats_dc: isset($data['stats_dc']) ? (int) $data['stats_dc'] : null,
            call: isset($data['call']) ? Hydrator::object($data['call'], \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class) : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
            pending_suggestions: isset($data['pending_suggestions']) ? Hydrator::deep($data['pending_suggestions']) : null,
            groupcall_default_join_as: isset($data['groupcall_default_join_as']) ? Hydrator::object($data['groupcall_default_join_as'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            theme_emoticon: isset($data['theme_emoticon']) ? (string) $data['theme_emoticon'] : null,
            requests_pending: isset($data['requests_pending']) ? (int) $data['requests_pending'] : null,
            recent_requesters: isset($data['recent_requesters']) ? Hydrator::deep($data['recent_requesters']) : null,
            default_send_as: isset($data['default_send_as']) ? Hydrator::object($data['default_send_as'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            available_reactions: isset($data['available_reactions']) ? Hydrator::object($data['available_reactions'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions::class) : null,
            reactions_limit: isset($data['reactions_limit']) ? (int) $data['reactions_limit'] : null,
            stories: isset($data['stories']) ? Hydrator::object($data['stories'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerStories::class) : null,
            wallpaper: isset($data['wallpaper']) ? Hydrator::object($data['wallpaper'], \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class) : null,
            boosts_applied: isset($data['boosts_applied']) ? (int) $data['boosts_applied'] : null,
            boosts_unrestrict: isset($data['boosts_unrestrict']) ? (int) $data['boosts_unrestrict'] : null,
            emojiset: isset($data['emojiset']) ? Hydrator::object($data['emojiset'], \Bazzastyle\BazzaUserBot\Tl\Type\StickerSet::class) : null,
            bot_verification: isset($data['bot_verification']) ? Hydrator::object($data['bot_verification'], \Bazzastyle\BazzaUserBot\Tl\Type\BotVerification::class) : null,
            stargifts_count: isset($data['stargifts_count']) ? (int) $data['stargifts_count'] : null,
            send_paid_messages_stars: isset($data['send_paid_messages_stars']) ? (int) $data['send_paid_messages_stars'] : null,
            main_tab: isset($data['main_tab']) ? Hydrator::object($data['main_tab'], \Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab::class) : null,
            guard_bot_id: isset($data['guard_bot_id']) ? (int) $data['guard_bot_id'] : null,
            share_theme: isset($data['share_theme']) ? Hydrator::object($data['share_theme'], \Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme::class) : null,
        );
    }
}
