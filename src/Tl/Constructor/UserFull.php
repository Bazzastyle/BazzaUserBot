<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Extended user info
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/userFull.html
 *
 * @param int $id User ID
 * @param Type\PeerSettings $settings Peer settings
 * @param Type\PeerNotifySettings $notify_settings Notification settings
 * @param int $common_chats_count Chats in common with this user
 * @param bool $blocked Whether you have blocked this user
 * @param bool $phone_calls_available Whether this user can make VoIP calls
 * @param bool $phone_calls_private Whether this user's privacy settings allow you to call them
 * @param bool $can_pin_message Whether you can pin messages in the chat with this user, you can do
 *     this only for a chat with yourself
 * @param bool $has_scheduled Whether [scheduled
 *     messages](https://core.telegram.org/api/scheduled-messages) are
 *     available
 * @param bool $video_calls_available Whether the user can receive video calls
 * @param bool $voice_messages_forbidden Whether this user doesn't allow sending voice messages in a
 *     private chat with them
 * @param bool $translations_disabled Whether the [real-time chat translation
 *     popup](https://core.telegram.org/api/translation) should be
 *     hidden.
 * @param bool $stories_pinned_available Whether this user has some [pinned
 *     stories](https://core.telegram.org/api/stories#pinned-or-archived-stories).
 * @param bool $blocked_my_stories_from Whether we've [blocked this user, preventing them from
 *     seeing our stories »](https://core.telegram.org/api/block).
 * @param bool $wallpaper_overridden Whether the other user has chosen a custom wallpaper for us
 *     using
 *     [messages.setChatWallPaper](https://docs.madelineproto.xyz/API_docs/methods/messages.setChatWallPaper.html)
 *     and the `for_both` flag, see [here
 *     »](https://core.telegram.org/api/wallpapers#installing-wallpapers-in-a-specific-chat-or-channel)
 *     for more info.
 * @param bool $contact_require_premium If set, we cannot write to this user: subscribe to [Telegram
 *     Premium](https://core.telegram.org/api/premium) to get
 *     permission to write to this user. To set this flag for
 *     ourselves invoke
 *     [account.setGlobalPrivacySettings](https://docs.madelineproto.xyz/API_docs/methods/account.setGlobalPrivacySettings.html),
 *     setting the `settings.new_noncontact_peers_require_premium`
 *     flag, see [here
 *     »](https://core.telegram.org/api/privacy#require-premium-for-new-non-contact-users)
 *     for more info.
 * @param bool $read_dates_private If set, we cannot fetch the exact read date of messages we send
 *     to this user using
 *     [messages.getOutboxReadDate](https://docs.madelineproto.xyz/API_docs/methods/messages.getOutboxReadDate.html).
 *     The exact read date of messages might still be unavailable for
 *     other reasons, see [here
 *     »](https://docs.madelineproto.xyz/API_docs/methods/messages.getOutboxReadDate.html)
 *     for more info. To set this flag for ourselves invoke
 *     [account.setGlobalPrivacySettings](https://docs.madelineproto.xyz/API_docs/methods/account.setGlobalPrivacySettings.html),
 *     setting the `settings.hide_read_marks` flag.
 * @param bool $sponsored_enabled
 * @param bool $can_view_revenue
 * @param bool $bot_can_manage_emoji_status
 * @param bool $display_gifts_button
 * @param bool $noforwards_my_enabled
 * @param bool $noforwards_peer_enabled
 * @param bool $unofficial_security_risk
 * @param string|null $about Bio of the user
 * @param Type\Photo|null $personal_photo Personal profile photo, to be shown instead of
 *     `profile_photo`.
 * @param Type\Photo|null $profile_photo Profile photo
 * @param Type\Photo|null $fallback_photo Fallback profile photo, displayed if no photo is present
 *     in `profile_photo` or `personal_photo`, due to privacy
 *     settings.
 * @param Type\BotInfo|null $bot_info For bots, info about the bot (bot commands, etc)
 * @param int|null $pinned_msg_id Message ID of the last [pinned
 *     message](https://core.telegram.org/api/pin)
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 * @param int|null $ttl_period Time To Live of all messages in this chat; once a message is this
 *     many seconds old, it must be deleted.
 * @param Type\ChatTheme|null $theme [The chat theme associated with this user
 *     »](https://core.telegram.org/api/themes#chat-themes).
 * @param string|null $private_forward_name Anonymized text to be shown instead of the user's name
 *     on forwarded messages
 * @param Type\ChatAdminRights|null $bot_group_admin_rights A [suggested set of administrator
 *     rights](https://core.telegram.org/api/rights#suggested-bot-rights)
 *     for the bot, to be shown when adding the
 *     bot as admin to a group, see [here for
 *     more info on how to handle them
 *     »](https://core.telegram.org/api/rights#suggested-bot-rights).
 * @param Type\ChatAdminRights|null $bot_broadcast_admin_rights A [suggested set of administrator
 *     rights](https://core.telegram.org/api/rights#suggested-bot-rights)
 *     for the bot, to be shown when adding
 *     the bot as admin to a channel, see
 *     [here for more info on how to handle
 *     them
 *     »](https://core.telegram.org/api/rights#suggested-bot-rights).
 * @param Type\WallPaper|null $wallpaper [Wallpaper](https://core.telegram.org/api/wallpapers) to
 *     use in the private chat with the user.
 * @param Type\PeerStories|null $stories Active [stories »](https://core.telegram.org/api/stories)
 * @param Type\BusinessWorkHours|null $business_work_hours
 * @param Type\BusinessLocation|null $business_location
 * @param Type\BusinessGreetingMessage|null $business_greeting_message
 * @param Type\BusinessAwayMessage|null $business_away_message
 * @param Type\BusinessIntro|null $business_intro
 * @param Type\Birthday|null $birthday
 * @param int|null $personal_channel_id
 * @param int|null $personal_channel_message
 * @param int|null $stargifts_count
 * @param Type\StarRefProgram|null $starref_program
 * @param Type\BotVerification|null $bot_verification
 * @param int|null $send_paid_messages_stars
 * @param Type\DisallowedGiftsSettings|null $disallowed_gifts
 * @param Type\StarsRating|null $stars_rating
 * @param Type\StarsRating|null $stars_my_pending_rating
 * @param int|null $stars_my_pending_rating_date
 * @param Type\ProfileTab|null $main_tab
 * @param Type\Document|null $saved_music
 * @param Type\TextWithEntities|null $note
 * @param int|null $bot_manager_id
 * @param Type\Wallet\Card|null $wallet_card
 * @param Type\ShareTheme|null $share_theme
 * @param Type\BotProfileWidget|null $bot_profile_widget
 */
final readonly class UserFull implements \Bazzastyle\BazzaUserBot\Tl\Type\UserFull
{
    use ConstructorTrait;

    public const TL = 'userFull';
    public const FLAG_TRUE = ['blocked', 'phone_calls_available', 'phone_calls_private', 'can_pin_message', 'has_scheduled', 'video_calls_available', 'voice_messages_forbidden', 'translations_disabled', 'stories_pinned_available', 'blocked_my_stories_from', 'wallpaper_overridden', 'contact_require_premium', 'read_dates_private', 'sponsored_enabled', 'can_view_revenue', 'bot_can_manage_emoji_status', 'display_gifts_button', 'noforwards_my_enabled', 'noforwards_peer_enabled', 'unofficial_security_risk'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerSettings $settings,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings,
        public int $common_chats_count,
        public bool $blocked = false,
        public bool $phone_calls_available = false,
        public bool $phone_calls_private = false,
        public bool $can_pin_message = false,
        public bool $has_scheduled = false,
        public bool $video_calls_available = false,
        public bool $voice_messages_forbidden = false,
        public bool $translations_disabled = false,
        public bool $stories_pinned_available = false,
        public bool $blocked_my_stories_from = false,
        public bool $wallpaper_overridden = false,
        public bool $contact_require_premium = false,
        public bool $read_dates_private = false,
        public bool $sponsored_enabled = false,
        public bool $can_view_revenue = false,
        public bool $bot_can_manage_emoji_status = false,
        public bool $display_gifts_button = false,
        public bool $noforwards_my_enabled = false,
        public bool $noforwards_peer_enabled = false,
        public bool $unofficial_security_risk = false,
        public ?string $about = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $personal_photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $profile_photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $fallback_photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotInfo $bot_info = null,
        public ?int $pinned_msg_id = null,
        public ?int $folder_id = null,
        public ?int $ttl_period = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatTheme $theme = null,
        public ?string $private_forward_name = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $bot_group_admin_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights $bot_broadcast_admin_rights = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WallPaper $wallpaper = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PeerStories $stories = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BusinessWorkHours $business_work_hours = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BusinessLocation $business_location = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BusinessGreetingMessage $business_greeting_message = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BusinessAwayMessage $business_away_message = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BusinessIntro $business_intro = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Birthday $birthday = null,
        public ?int $personal_channel_id = null,
        public ?int $personal_channel_message = null,
        public ?int $stargifts_count = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarRefProgram $starref_program = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotVerification $bot_verification = null,
        public ?int $send_paid_messages_stars = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DisallowedGiftsSettings $disallowed_gifts = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsRating $stars_rating = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsRating $stars_my_pending_rating = null,
        public ?int $stars_my_pending_rating_date = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab $main_tab = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Document $saved_music = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities $note = null,
        public ?int $bot_manager_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Card $wallet_card = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme $share_theme = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\BotProfileWidget $bot_profile_widget = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            settings: Hydrator::object($data['settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerSettings::class),
            notify_settings: Hydrator::object($data['notify_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class),
            common_chats_count: (int) ($data['common_chats_count'] ?? 0),
            blocked: (bool) ($data['blocked'] ?? false),
            phone_calls_available: (bool) ($data['phone_calls_available'] ?? false),
            phone_calls_private: (bool) ($data['phone_calls_private'] ?? false),
            can_pin_message: (bool) ($data['can_pin_message'] ?? false),
            has_scheduled: (bool) ($data['has_scheduled'] ?? false),
            video_calls_available: (bool) ($data['video_calls_available'] ?? false),
            voice_messages_forbidden: (bool) ($data['voice_messages_forbidden'] ?? false),
            translations_disabled: (bool) ($data['translations_disabled'] ?? false),
            stories_pinned_available: (bool) ($data['stories_pinned_available'] ?? false),
            blocked_my_stories_from: (bool) ($data['blocked_my_stories_from'] ?? false),
            wallpaper_overridden: (bool) ($data['wallpaper_overridden'] ?? false),
            contact_require_premium: (bool) ($data['contact_require_premium'] ?? false),
            read_dates_private: (bool) ($data['read_dates_private'] ?? false),
            sponsored_enabled: (bool) ($data['sponsored_enabled'] ?? false),
            can_view_revenue: (bool) ($data['can_view_revenue'] ?? false),
            bot_can_manage_emoji_status: (bool) ($data['bot_can_manage_emoji_status'] ?? false),
            display_gifts_button: (bool) ($data['display_gifts_button'] ?? false),
            noforwards_my_enabled: (bool) ($data['noforwards_my_enabled'] ?? false),
            noforwards_peer_enabled: (bool) ($data['noforwards_peer_enabled'] ?? false),
            unofficial_security_risk: (bool) ($data['unofficial_security_risk'] ?? false),
            about: isset($data['about']) ? (string) $data['about'] : null,
            personal_photo: isset($data['personal_photo']) ? Hydrator::object($data['personal_photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            profile_photo: isset($data['profile_photo']) ? Hydrator::object($data['profile_photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            fallback_photo: isset($data['fallback_photo']) ? Hydrator::object($data['fallback_photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            bot_info: isset($data['bot_info']) ? Hydrator::object($data['bot_info'], \Bazzastyle\BazzaUserBot\Tl\Type\BotInfo::class) : null,
            pinned_msg_id: isset($data['pinned_msg_id']) ? (int) $data['pinned_msg_id'] : null,
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
            theme: isset($data['theme']) ? Hydrator::object($data['theme'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatTheme::class) : null,
            private_forward_name: isset($data['private_forward_name']) ? (string) $data['private_forward_name'] : null,
            bot_group_admin_rights: isset($data['bot_group_admin_rights']) ? Hydrator::object($data['bot_group_admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
            bot_broadcast_admin_rights: isset($data['bot_broadcast_admin_rights']) ? Hydrator::object($data['bot_broadcast_admin_rights'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatAdminRights::class) : null,
            wallpaper: isset($data['wallpaper']) ? Hydrator::object($data['wallpaper'], \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper::class) : null,
            stories: isset($data['stories']) ? Hydrator::object($data['stories'], \Bazzastyle\BazzaUserBot\Tl\Type\PeerStories::class) : null,
            business_work_hours: isset($data['business_work_hours']) ? Hydrator::object($data['business_work_hours'], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessWorkHours::class) : null,
            business_location: isset($data['business_location']) ? Hydrator::object($data['business_location'], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessLocation::class) : null,
            business_greeting_message: isset($data['business_greeting_message']) ? Hydrator::object($data['business_greeting_message'], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessGreetingMessage::class) : null,
            business_away_message: isset($data['business_away_message']) ? Hydrator::object($data['business_away_message'], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessAwayMessage::class) : null,
            business_intro: isset($data['business_intro']) ? Hydrator::object($data['business_intro'], \Bazzastyle\BazzaUserBot\Tl\Type\BusinessIntro::class) : null,
            birthday: isset($data['birthday']) ? Hydrator::object($data['birthday'], \Bazzastyle\BazzaUserBot\Tl\Type\Birthday::class) : null,
            personal_channel_id: isset($data['personal_channel_id']) ? (int) $data['personal_channel_id'] : null,
            personal_channel_message: isset($data['personal_channel_message']) ? (int) $data['personal_channel_message'] : null,
            stargifts_count: isset($data['stargifts_count']) ? (int) $data['stargifts_count'] : null,
            starref_program: isset($data['starref_program']) ? Hydrator::object($data['starref_program'], \Bazzastyle\BazzaUserBot\Tl\Type\StarRefProgram::class) : null,
            bot_verification: isset($data['bot_verification']) ? Hydrator::object($data['bot_verification'], \Bazzastyle\BazzaUserBot\Tl\Type\BotVerification::class) : null,
            send_paid_messages_stars: isset($data['send_paid_messages_stars']) ? (int) $data['send_paid_messages_stars'] : null,
            disallowed_gifts: isset($data['disallowed_gifts']) ? Hydrator::object($data['disallowed_gifts'], \Bazzastyle\BazzaUserBot\Tl\Type\DisallowedGiftsSettings::class) : null,
            stars_rating: isset($data['stars_rating']) ? Hydrator::object($data['stars_rating'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsRating::class) : null,
            stars_my_pending_rating: isset($data['stars_my_pending_rating']) ? Hydrator::object($data['stars_my_pending_rating'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsRating::class) : null,
            stars_my_pending_rating_date: isset($data['stars_my_pending_rating_date']) ? (int) $data['stars_my_pending_rating_date'] : null,
            main_tab: isset($data['main_tab']) ? Hydrator::object($data['main_tab'], \Bazzastyle\BazzaUserBot\Tl\Type\ProfileTab::class) : null,
            saved_music: isset($data['saved_music']) ? Hydrator::object($data['saved_music'], \Bazzastyle\BazzaUserBot\Tl\Type\Document::class) : null,
            note: isset($data['note']) ? Hydrator::object($data['note'], \Bazzastyle\BazzaUserBot\Tl\Type\TextWithEntities::class) : null,
            bot_manager_id: isset($data['bot_manager_id']) ? (int) $data['bot_manager_id'] : null,
            wallet_card: isset($data['wallet_card']) ? Hydrator::object($data['wallet_card'], \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\Card::class) : null,
            share_theme: isset($data['share_theme']) ? Hydrator::object($data['share_theme'], \Bazzastyle\BazzaUserBot\Tl\Type\ShareTheme::class) : null,
            bot_profile_widget: isset($data['bot_profile_widget']) ? Hydrator::object($data['bot_profile_widget'], \Bazzastyle\BazzaUserBot\Tl\Type\BotProfileWidget::class) : null,
        );
    }
}
