<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Current configuration
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/config.html
 *
 * @param int $date Current date at the server
 * @param int $expires Expiration date of this config: when it expires it'll have to be refetched
 *     using
 *     [help.getConfig](https://docs.madelineproto.xyz/API_docs/methods/help.getConfig.html)
 * @param bool $test_mode Whether we're connected to the test DCs
 * @param int $this_dc ID of the DC that returned the reply
 * @param list<Type\DcOption> $dc_options DC IP list
 * @param string $dc_txt_domain_name Domain name for fetching encrypted DC list from DNS TXT record
 * @param int $chat_size_max Maximum member count for normal
 *     [groups](https://core.telegram.org/api/channel)
 * @param int $megagroup_size_max Maximum member count for
 *     [supergroups](https://core.telegram.org/api/channel)
 * @param int $forwarded_count_max Maximum number of messages that can be forwarded at once using
 *     [messages.forwardMessages](https://docs.madelineproto.xyz/API_docs/methods/messages.forwardMessages.html).
 * @param int $online_update_period_ms The client should [update its online
 *     status](https://docs.madelineproto.xyz/API_docs/methods/account.updateStatus.html)
 *     every N milliseconds
 * @param int $offline_blur_timeout_ms Delay before offline status needs to be sent to the server
 * @param int $offline_idle_timeout_ms Time without any user activity after which it should be
 *     treated offline
 * @param int $online_cloud_timeout_ms If we are offline, but were online from some other client in
 *     last `online_cloud_timeout_ms` milliseconds after we had gone
 *     offline, then delay offline notification for
 *     `notify_cloud_delay_ms` milliseconds.
 * @param int $notify_cloud_delay_ms If we are offline, but online from some other client then delay
 *     sending the offline notification for `notify_cloud_delay_ms`
 *     milliseconds.
 * @param int $notify_default_delay_ms If some other client is online, then delay notification for
 *     `notification_default_delay_ms` milliseconds
 * @param int $push_chat_period_ms Not for client use
 * @param int $push_chat_limit Not for client use
 * @param int $edit_time_limit Only messages with age smaller than the one specified can be edited
 * @param int $revoke_time_limit Only channel/supergroup messages with age smaller than the
 *     specified can be deleted
 * @param int $revoke_pm_time_limit Only private messages with age smaller than the specified can be
 *     deleted
 * @param int $rating_e_decay Exponential decay rate for computing [top peer
 *     rating](https://core.telegram.org/api/top-rating)
 * @param int $stickers_recent_limit Maximum number of recent stickers
 * @param int $channels_read_media_period Indicates that round videos (video notes) and voice
 *     messages sent in channels and older than the specified
 *     period must be marked as read
 * @param int $call_receive_timeout_ms Maximum allowed outgoing ring time in VoIP calls: if the user
 *     we're calling doesn't reply within the specified time (in
 *     milliseconds), we should hang up the call
 * @param int $call_ring_timeout_ms Maximum allowed incoming ring time in VoIP calls: if the current
 *     user doesn't reply within the specified time (in milliseconds),
 *     the call will be automatically refused
 * @param int $call_connect_timeout_ms VoIP connection timeout: if the instance of libtgvoip on the
 *     other side of the call doesn't connect to our instance of
 *     libtgvoip within the specified time (in milliseconds), the
 *     call must be aborted
 * @param int $call_packet_timeout_ms If during a VoIP call a packet isn't received for the
 *     specified period of time, the call must be aborted
 * @param string $me_url_prefix The domain to use to parse [deep links
 *     »](https://core.telegram.org/api/links).
 * @param int $caption_length_max Maximum length of caption (length in utf8 codepoints)
 * @param int $message_length_max Maximum length of messages (length in utf8 codepoints)
 * @param int $webfile_dc_id DC ID to use to download
 *     [webfiles](https://core.telegram.org/api/files#downloading-webfiles)
 * @param bool $default_p2p_contacts Whether the client should use P2P by default for phone calls
 *     with contacts
 * @param bool $preload_featured_stickers Whether the client should preload featured stickers
 * @param bool $revoke_pm_inbox Whether incoming private messages can be deleted for both
 *     participants
 * @param bool $blocked_mode Indicates that telegram is *probably* censored by governments/ISPs in
 *     the current region
 * @param bool $force_try_ipv6 Whether to forcefully connect using IPv6
 *     [dcOptions](https://docs.madelineproto.xyz/API_docs/types/DcOption.html),
 *     even if the client knows that IPv4 is available.
 * @param bool $fpnv_allowed
 * @param int|null $tmp_sessions Temporary [passport](https://core.telegram.org/passport) sessions
 * @param string|null $autoupdate_url_prefix URL to use to auto-update the current app
 * @param string|null $gif_search_username Username of the bot to use to search for GIFs
 * @param string|null $venue_search_username Username of the bot to use to search for venues
 * @param string|null $img_search_username Username of the bot to use for image search
 * @param string|null $static_maps_provider ID of the map provider to use for venues
 * @param string|null $suggested_lang_code Suggested language code
 * @param int|null $lang_pack_version Language pack version
 * @param int|null $base_lang_pack_version Basic language pack version
 * @param Type\Reaction|null $reactions_default Default [message
 *     reaction](https://core.telegram.org/api/reactions)
 * @param string|null $autologin_token Autologin token, [click here for more info on URL
 *     authorization
 *     »](https://core.telegram.org/api/url-authorization#link-url-authorization).
 */
final readonly class Config implements \Bazzastyle\BazzaUserBot\Tl\Type\Config
{
    use ConstructorTrait;

    public const TL = 'config';
    public const FLAG_TRUE = ['default_p2p_contacts', 'preload_featured_stickers', 'revoke_pm_inbox', 'blocked_mode', 'force_try_ipv6', 'fpnv_allowed'];

    public function __construct(
        public int $date,
        public int $expires,
        public bool $test_mode,
        public int $this_dc,
        public array $dc_options,
        public string $dc_txt_domain_name,
        public int $chat_size_max,
        public int $megagroup_size_max,
        public int $forwarded_count_max,
        public int $online_update_period_ms,
        public int $offline_blur_timeout_ms,
        public int $offline_idle_timeout_ms,
        public int $online_cloud_timeout_ms,
        public int $notify_cloud_delay_ms,
        public int $notify_default_delay_ms,
        public int $push_chat_period_ms,
        public int $push_chat_limit,
        public int $edit_time_limit,
        public int $revoke_time_limit,
        public int $revoke_pm_time_limit,
        public int $rating_e_decay,
        public int $stickers_recent_limit,
        public int $channels_read_media_period,
        public int $call_receive_timeout_ms,
        public int $call_ring_timeout_ms,
        public int $call_connect_timeout_ms,
        public int $call_packet_timeout_ms,
        public string $me_url_prefix,
        public int $caption_length_max,
        public int $message_length_max,
        public int $webfile_dc_id,
        public bool $default_p2p_contacts = false,
        public bool $preload_featured_stickers = false,
        public bool $revoke_pm_inbox = false,
        public bool $blocked_mode = false,
        public bool $force_try_ipv6 = false,
        public bool $fpnv_allowed = false,
        public ?int $tmp_sessions = null,
        public ?string $autoupdate_url_prefix = null,
        public ?string $gif_search_username = null,
        public ?string $venue_search_username = null,
        public ?string $img_search_username = null,
        public ?string $static_maps_provider = null,
        public ?string $suggested_lang_code = null,
        public ?int $lang_pack_version = null,
        public ?int $base_lang_pack_version = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Reaction $reactions_default = null,
        public ?string $autologin_token = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            expires: (int) ($data['expires'] ?? 0),
            test_mode: (bool) ($data['test_mode'] ?? false),
            this_dc: (int) ($data['this_dc'] ?? 0),
            dc_options: Hydrator::list($data['dc_options'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\DcOption::class),
            dc_txt_domain_name: (string) ($data['dc_txt_domain_name'] ?? ''),
            chat_size_max: (int) ($data['chat_size_max'] ?? 0),
            megagroup_size_max: (int) ($data['megagroup_size_max'] ?? 0),
            forwarded_count_max: (int) ($data['forwarded_count_max'] ?? 0),
            online_update_period_ms: (int) ($data['online_update_period_ms'] ?? 0),
            offline_blur_timeout_ms: (int) ($data['offline_blur_timeout_ms'] ?? 0),
            offline_idle_timeout_ms: (int) ($data['offline_idle_timeout_ms'] ?? 0),
            online_cloud_timeout_ms: (int) ($data['online_cloud_timeout_ms'] ?? 0),
            notify_cloud_delay_ms: (int) ($data['notify_cloud_delay_ms'] ?? 0),
            notify_default_delay_ms: (int) ($data['notify_default_delay_ms'] ?? 0),
            push_chat_period_ms: (int) ($data['push_chat_period_ms'] ?? 0),
            push_chat_limit: (int) ($data['push_chat_limit'] ?? 0),
            edit_time_limit: (int) ($data['edit_time_limit'] ?? 0),
            revoke_time_limit: (int) ($data['revoke_time_limit'] ?? 0),
            revoke_pm_time_limit: (int) ($data['revoke_pm_time_limit'] ?? 0),
            rating_e_decay: (int) ($data['rating_e_decay'] ?? 0),
            stickers_recent_limit: (int) ($data['stickers_recent_limit'] ?? 0),
            channels_read_media_period: (int) ($data['channels_read_media_period'] ?? 0),
            call_receive_timeout_ms: (int) ($data['call_receive_timeout_ms'] ?? 0),
            call_ring_timeout_ms: (int) ($data['call_ring_timeout_ms'] ?? 0),
            call_connect_timeout_ms: (int) ($data['call_connect_timeout_ms'] ?? 0),
            call_packet_timeout_ms: (int) ($data['call_packet_timeout_ms'] ?? 0),
            me_url_prefix: (string) ($data['me_url_prefix'] ?? ''),
            caption_length_max: (int) ($data['caption_length_max'] ?? 0),
            message_length_max: (int) ($data['message_length_max'] ?? 0),
            webfile_dc_id: (int) ($data['webfile_dc_id'] ?? 0),
            default_p2p_contacts: (bool) ($data['default_p2p_contacts'] ?? false),
            preload_featured_stickers: (bool) ($data['preload_featured_stickers'] ?? false),
            revoke_pm_inbox: (bool) ($data['revoke_pm_inbox'] ?? false),
            blocked_mode: (bool) ($data['blocked_mode'] ?? false),
            force_try_ipv6: (bool) ($data['force_try_ipv6'] ?? false),
            fpnv_allowed: (bool) ($data['fpnv_allowed'] ?? false),
            tmp_sessions: isset($data['tmp_sessions']) ? (int) $data['tmp_sessions'] : null,
            autoupdate_url_prefix: isset($data['autoupdate_url_prefix']) ? (string) $data['autoupdate_url_prefix'] : null,
            gif_search_username: isset($data['gif_search_username']) ? (string) $data['gif_search_username'] : null,
            venue_search_username: isset($data['venue_search_username']) ? (string) $data['venue_search_username'] : null,
            img_search_username: isset($data['img_search_username']) ? (string) $data['img_search_username'] : null,
            static_maps_provider: isset($data['static_maps_provider']) ? (string) $data['static_maps_provider'] : null,
            suggested_lang_code: isset($data['suggested_lang_code']) ? (string) $data['suggested_lang_code'] : null,
            lang_pack_version: isset($data['lang_pack_version']) ? (int) $data['lang_pack_version'] : null,
            base_lang_pack_version: isset($data['base_lang_pack_version']) ? (int) $data['base_lang_pack_version'] : null,
            reactions_default: isset($data['reactions_default']) ? Hydrator::object($data['reactions_default'], \Bazzastyle\BazzaUserBot\Tl\Type\Reaction::class) : null,
            autologin_token: isset($data['autologin_token']) ? (string) $data['autologin_token'] : null,
        );
    }
}
