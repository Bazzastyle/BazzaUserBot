<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indicates info about a certain user.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/user.html
 *
 * @param int $id ID of the user, see [here »](https://core.telegram.org/api/peers#peer-id) for
 *     more info and the available ID range.
 * @param bool $self Whether this user indicates the currently logged in user
 * @param bool $contact Whether this user is a contact When updating the [local peer
 *     database](https://core.telegram.org/api/peers), do not apply changes to this
 *     field if the `min` flag is set.
 * @param bool $mutual_contact Whether this user is a mutual contact. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), do not apply changes
 *     to this field if the `min` flag is set.
 * @param bool $deleted Whether the account of this user was deleted. Changes to this flag should
 *     invalidate the local
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html)
 *     cache for this user ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $bot Is this user a bot? Changes to this flag should invalidate the local
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html)
 *     cache for this user ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 * @param bool $bot_chat_history Can the bot see all messages in groups?
 * @param bool $bot_nochats Can the bot be added to groups?
 * @param bool $verified Whether this user is verified
 * @param bool $restricted Access to this user must be restricted for the reason specified in
 *     `restriction_reason`
 * @param bool $min See [min](https://core.telegram.org/api/min)
 * @param bool $bot_inline_geo Whether the bot can request our geolocation in inline mode
 * @param bool $support Whether this is an official support user
 * @param bool $scam This may be a scam user
 * @param bool $apply_min_photo If set and `min` is set, the value of `photo` can be used to update
 *     the local database, see the documentation of that flag for more
 *     info.
 * @param bool $fake If set, this user was reported by many users as a fake or scam user: be careful
 *     when interacting with them.
 * @param bool $bot_attach_menu Whether this bot offers an [attachment menu web
 *     app](https://core.telegram.org/api/bots/attach)
 * @param bool $premium Whether this user is a Telegram Premium user Changes to this flag should
 *     invalidate the local
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html)
 *     cache for this user ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for more info.
 *     Changes to this flag if the `self` flag is set should also trigger the
 *     following calls, to refresh the respective caches: - The
 *     [help.getConfig](https://docs.madelineproto.xyz/API_docs/methods/help.getConfig.html)
 *     cache - The
 *     [messages.getTopReactions](https://docs.madelineproto.xyz/API_docs/methods/messages.getTopReactions.html)
 *     cache if the `bot` flag is **not** set
 * @param bool $attach_menu_enabled Whether we installed the [attachment menu web
 *     app](https://core.telegram.org/api/bots/attach) offered by this
 *     bot. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), do not apply
 *     changes to this field if the `min` flag is set.
 * @param bool $bot_can_edit
 * @param bool $close_friend
 * @param bool $stories_hidden
 * @param bool $stories_unavailable
 * @param bool $contact_require_premium
 * @param bool $bot_business
 * @param bool $bot_has_main_app
 * @param bool $bot_forum_view
 * @param bool $bot_forum_can_manage_topics
 * @param bool $bot_can_manage_bots
 * @param bool $bot_guestchat
 * @param bool $bot_guard
 * @param bool $bot_forum_sidebar
 * @param int|null $access_hash Access hash of the user, see [here
 *     »](https://core.telegram.org/api/peers#access-hash) for more info.
 *     If this flag is set, when updating the [local peer
 *     database](https://core.telegram.org/api/peers), generate a virtual
 *     flag called `min_access_hash`, which is: - Set to `true` if `min` is
 *     set AND -- The `phone` flag is **not** set OR -- The `phone` flag is
 *     set and the associated phone number string is non-empty - Set to
 *     `false` otherwise. Then, apply both `access_hash` and
 *     `min_access_hash` to the local database if: - `min_access_hash` is
 *     false OR - `min_access_hash` is true AND -- There is no locally
 *     cached object for this user OR -- There is no `access_hash` in the
 *     local cache OR -- The cached object's `min_access_hash` is also true
 *     If the final merged object stored to the database has the
 *     `min_access_hash` field set to true, the related `access_hash` is
 *     **only** suitable to use in [`inputPeerPhotoFileLocation`
 *     »](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerPhotoFileLocation.html),
 *     to directly [download the profile
 *     pictures](https://core.telegram.org/api/files) of users, everywhere
 *     else a `inputPeer*FromMessage` constructor will have to be generated
 *     as specified [here »](https://core.telegram.org/api/min). Bots can
 *     also use min access hashes in some conditions, by passing `0`
 *     instead of the min access hash.
 * @param string|null $first_name First name. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), apply changes to
 *     this field only if: - The `min` flag is not set OR - The `min`
 *     flag is set AND -- The `min` flag of the locally cached user entry
 *     is set.
 * @param string|null $last_name Last name. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), apply changes to
 *     this field only if: - The `min` flag is not set OR - The `min` flag
 *     is set AND -- The `min` flag of the locally cached user entry is
 *     set.
 * @param string|null $username Main active username. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), apply changes to
 *     this field only if: - The `min` flag is not set OR - The `min` flag
 *     is set AND -- The `min` flag of the locally cached user entry is
 *     set. Changes to this flag should invalidate the local
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html)
 *     cache for this user ID if the above conditions are respected and the
 *     `bot_can_edit` flag is also set.
 * @param string|null $phone Phone number. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), apply changes to this
 *     field only if: - The `min` flag is not set OR - The `min` flag is set
 *     AND -- The `min` flag of the locally cached user entry is set.
 * @param Type\UserProfilePhoto|null $photo Profile picture of user. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), apply
 *     changes to this field only if: - The `min` flag is not
 *     set OR - The `min` flag is set AND -- The
 *     `apply_min_photo` flag is set OR -- The `min` flag of
 *     the locally cached user entry is set.
 * @param Type\UserStatus|null $status Online status of user. When updating the [local peer
 *     database](https://core.telegram.org/api/peers), apply changes
 *     to this field only if: - The `min` flag is not set OR - The
 *     `min` flag is set AND -- The `min` flag of the locally cached
 *     user entry is set OR -- The locally cached user entry is
 *     equal to
 *     [userStatusEmpty](https://docs.madelineproto.xyz/API_docs/constructors/userStatusEmpty.html).
 * @param int|null $bot_info_version Version of the [bot_info field in
 *     userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html),
 *     incremented every time it changes. Changes to this flag should
 *     invalidate the local
 *     [userFull](https://docs.madelineproto.xyz/API_docs/constructors/userFull.html)
 *     cache for this user ID, see [here
 *     »](https://core.telegram.org/api/peers#full-info-database) for
 *     more info.
 * @param list<Type\RestrictionReason>|null $restriction_reason Contains the reason why access to
 *     this user must be restricted.
 * @param string|null $bot_inline_placeholder Inline placeholder for this inline bot
 * @param string|null $lang_code Language code of the user
 * @param Type\EmojiStatus|null $emoji_status [Emoji
 *     status](https://core.telegram.org/api/emoji-status)
 * @param list<Type\Username>|null $usernames
 * @param Type\RecentStory|null $stories_max_id
 * @param Type\PeerColor|null $color
 * @param Type\PeerColor|null $profile_color
 * @param int|null $bot_active_users
 * @param int|null $bot_verification_icon
 * @param int|null $send_paid_messages_stars
 * @param int|null $linked_community_id
 */
final readonly class User implements \Bazzastyle\BazzaUserBot\Tl\Type\User
{
    use ConstructorTrait;

    public const TL = 'user';
    public const FLAG_TRUE = ['self', 'contact', 'mutual_contact', 'deleted', 'bot', 'bot_chat_history', 'bot_nochats', 'verified', 'restricted', 'min', 'bot_inline_geo', 'support', 'scam', 'apply_min_photo', 'fake', 'bot_attach_menu', 'premium', 'attach_menu_enabled', 'bot_can_edit', 'close_friend', 'stories_hidden', 'stories_unavailable', 'contact_require_premium', 'bot_business', 'bot_has_main_app', 'bot_forum_view', 'bot_forum_can_manage_topics', 'bot_can_manage_bots', 'bot_guestchat', 'bot_guard', 'bot_forum_sidebar'];

    public function __construct(
        public int $id,
        public bool $self = false,
        public bool $contact = false,
        public bool $mutual_contact = false,
        public bool $deleted = false,
        public bool $bot = false,
        public bool $bot_chat_history = false,
        public bool $bot_nochats = false,
        public bool $verified = false,
        public bool $restricted = false,
        public bool $min = false,
        public bool $bot_inline_geo = false,
        public bool $support = false,
        public bool $scam = false,
        public bool $apply_min_photo = false,
        public bool $fake = false,
        public bool $bot_attach_menu = false,
        public bool $premium = false,
        public bool $attach_menu_enabled = false,
        public bool $bot_can_edit = false,
        public bool $close_friend = false,
        public bool $stories_hidden = false,
        public bool $stories_unavailable = false,
        public bool $contact_require_premium = false,
        public bool $bot_business = false,
        public bool $bot_has_main_app = false,
        public bool $bot_forum_view = false,
        public bool $bot_forum_can_manage_topics = false,
        public bool $bot_can_manage_bots = false,
        public bool $bot_guestchat = false,
        public bool $bot_guard = false,
        public bool $bot_forum_sidebar = false,
        public ?int $access_hash = null,
        public ?string $first_name = null,
        public ?string $last_name = null,
        public ?string $username = null,
        public ?string $phone = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\UserProfilePhoto $photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\UserStatus $status = null,
        public ?int $bot_info_version = null,
        public ?array $restriction_reason = null,
        public ?string $bot_inline_placeholder = null,
        public ?string $lang_code = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus $emoji_status = null,
        public ?array $usernames = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\RecentStory $stories_max_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $color = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerColor $profile_color = null,
        public ?int $bot_active_users = null,
        public ?int $bot_verification_icon = null,
        public ?int $send_paid_messages_stars = null,
        public ?int $linked_community_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            self: (bool) ($data['self'] ?? false),
            contact: (bool) ($data['contact'] ?? false),
            mutual_contact: (bool) ($data['mutual_contact'] ?? false),
            deleted: (bool) ($data['deleted'] ?? false),
            bot: (bool) ($data['bot'] ?? false),
            bot_chat_history: (bool) ($data['bot_chat_history'] ?? false),
            bot_nochats: (bool) ($data['bot_nochats'] ?? false),
            verified: (bool) ($data['verified'] ?? false),
            restricted: (bool) ($data['restricted'] ?? false),
            min: (bool) ($data['min'] ?? false),
            bot_inline_geo: (bool) ($data['bot_inline_geo'] ?? false),
            support: (bool) ($data['support'] ?? false),
            scam: (bool) ($data['scam'] ?? false),
            apply_min_photo: (bool) ($data['apply_min_photo'] ?? false),
            fake: (bool) ($data['fake'] ?? false),
            bot_attach_menu: (bool) ($data['bot_attach_menu'] ?? false),
            premium: (bool) ($data['premium'] ?? false),
            attach_menu_enabled: (bool) ($data['attach_menu_enabled'] ?? false),
            bot_can_edit: (bool) ($data['bot_can_edit'] ?? false),
            close_friend: (bool) ($data['close_friend'] ?? false),
            stories_hidden: (bool) ($data['stories_hidden'] ?? false),
            stories_unavailable: (bool) ($data['stories_unavailable'] ?? false),
            contact_require_premium: (bool) ($data['contact_require_premium'] ?? false),
            bot_business: (bool) ($data['bot_business'] ?? false),
            bot_has_main_app: (bool) ($data['bot_has_main_app'] ?? false),
            bot_forum_view: (bool) ($data['bot_forum_view'] ?? false),
            bot_forum_can_manage_topics: (bool) ($data['bot_forum_can_manage_topics'] ?? false),
            bot_can_manage_bots: (bool) ($data['bot_can_manage_bots'] ?? false),
            bot_guestchat: (bool) ($data['bot_guestchat'] ?? false),
            bot_guard: (bool) ($data['bot_guard'] ?? false),
            bot_forum_sidebar: (bool) ($data['bot_forum_sidebar'] ?? false),
            access_hash: isset($data['access_hash']) ? (int) $data['access_hash'] : null,
            first_name: isset($data['first_name']) ? (string) $data['first_name'] : null,
            last_name: isset($data['last_name']) ? (string) $data['last_name'] : null,
            username: isset($data['username']) ? (string) $data['username'] : null,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            photo: isset($data['photo']) ? Hydrator::object($data['photo'], \Bazzastyle\BazzaUserBot\Tl\Type\UserProfilePhoto::class) : null,
            status: isset($data['status']) ? Hydrator::object($data['status'], \Bazzastyle\BazzaUserBot\Tl\Type\UserStatus::class) : null,
            bot_info_version: isset($data['bot_info_version']) ? (int) $data['bot_info_version'] : null,
            restriction_reason: isset($data['restriction_reason']) ? Hydrator::list($data['restriction_reason'], \Bazzastyle\BazzaUserBot\Tl\Type\RestrictionReason::class) : null,
            bot_inline_placeholder: isset($data['bot_inline_placeholder']) ? (string) $data['bot_inline_placeholder'] : null,
            lang_code: isset($data['lang_code']) ? (string) $data['lang_code'] : null,
            emoji_status: isset($data['emoji_status']) ? Hydrator::object($data['emoji_status'], \Bazzastyle\BazzaUserBot\Tl\Type\EmojiStatus::class) : null,
            usernames: isset($data['usernames']) ? Hydrator::list($data['usernames'], \Bazzastyle\BazzaUserBot\Tl\Type\Username::class) : null,
            stories_max_id: isset($data['stories_max_id']) ? Hydrator::object($data['stories_max_id'], \Bazzastyle\BazzaUserBot\Tl\Type\RecentStory::class) : null,
            color: isset($data['color']) ? Hydrator::object($data['color'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class) : null,
            profile_color: isset($data['profile_color']) ? Hydrator::object($data['profile_color'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor::class) : null,
            bot_active_users: isset($data['bot_active_users']) ? (int) $data['bot_active_users'] : null,
            bot_verification_icon: isset($data['bot_verification_icon']) ? (int) $data['bot_verification_icon'] : null,
            send_paid_messages_stars: isset($data['send_paid_messages_stars']) ? (int) $data['send_paid_messages_stars'] : null,
            linked_community_id: isset($data['linked_community_id']) ? (int) $data['linked_community_id'] : null,
        );
    }
}
