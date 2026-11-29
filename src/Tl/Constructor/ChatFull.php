<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Full info about a basic group.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/chatFull.html
 *
 * @param int $id ID of the chat
 * @param string $about About string for this chat
 * @param Type\ChatParticipants $participants Participant list
 * @param Type\PeerNotifySettings $notify_settings Notification settings
 * @param bool $can_set_username Can we change the username of this chat
 * @param bool $has_scheduled Whether [scheduled
 *     messages](https://core.telegram.org/api/scheduled-messages) are
 *     available
 * @param bool $translations_disabled Whether the [real-time chat translation
 *     popup](https://core.telegram.org/api/translation) should be
 *     hidden.
 * @param bool $has_welcome_messages
 * @param Type\Photo|null $chat_photo Chat photo
 * @param Type\ExportedChatInvite|null $exported_invite Chat invite
 * @param list<Type\BotInfo>|null $bot_info Info about bots that are in this chat
 * @param int|null $pinned_msg_id Message ID of the last [pinned
 *     message](https://core.telegram.org/api/pin)
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 * @param Type\InputGroupCall|null $call Group call information
 * @param int|null $ttl_period Time-To-Live of messages sent by the current user to this chat
 * @param Type\Peer|null $groupcall_default_join_as When using
 *     [phone.getGroupCallJoinAs](https://docs.madelineproto.xyz/API_docs/methods/phone.getGroupCallJoinAs.html)
 *     to get a list of peers that can be used to join
 *     a group call, this field indicates the peer that
 *     should be selected by default.
 * @param string|null $theme_emoticon Emoji representing a specific chat theme
 * @param int|null $requests_pending Pending [join requests
 *     »](https://core.telegram.org/api/invites#join-requests)
 * @param list<int>|null $recent_requesters IDs of users who requested to join recently
 * @param Type\ChatReactions|null $available_reactions Allowed [message reactions
 *     »](https://core.telegram.org/api/reactions)
 * @param int|null $reactions_limit This flag may be used to impose a custom limit of unique
 *     reactions (i.e. a customizable version of
 *     [appConfig.reactions_uniq_max](https://core.telegram.org/api/config#reactions-uniq-max)).
 */
final readonly class ChatFull implements \Bazzastyle\BazzaUserBot\Tl\Type\ChatFull
{
    use ConstructorTrait;

    public const TL = 'chatFull';
    public const FLAG_TRUE = ['can_set_username', 'has_scheduled', 'translations_disabled', 'has_welcome_messages'];

    public function __construct(
        public int $id,
        public string $about,
        public \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipants $participants,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings,
        public bool $can_set_username = false,
        public bool $has_scheduled = false,
        public bool $translations_disabled = false,
        public bool $has_welcome_messages = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Photo $chat_photo = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite $exported_invite = null,
        public ?array $bot_info = null,
        public ?int $pinned_msg_id = null,
        public ?int $folder_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call = null,
        public ?int $ttl_period = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $groupcall_default_join_as = null,
        public ?string $theme_emoticon = null,
        public ?int $requests_pending = null,
        public ?array $recent_requesters = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions $available_reactions = null,
        public ?int $reactions_limit = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            about: (string) ($data['about'] ?? ''),
            participants: Hydrator::object($data['participants'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\ChatParticipants::class),
            notify_settings: Hydrator::object($data['notify_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class),
            can_set_username: (bool) ($data['can_set_username'] ?? false),
            has_scheduled: (bool) ($data['has_scheduled'] ?? false),
            translations_disabled: (bool) ($data['translations_disabled'] ?? false),
            has_welcome_messages: (bool) ($data['has_welcome_messages'] ?? false),
            chat_photo: isset($data['chat_photo']) ? Hydrator::object($data['chat_photo'], \Bazzastyle\BazzaUserBot\Tl\Type\Photo::class) : null,
            exported_invite: isset($data['exported_invite']) ? Hydrator::object($data['exported_invite'], \Bazzastyle\BazzaUserBot\Tl\Type\ExportedChatInvite::class) : null,
            bot_info: isset($data['bot_info']) ? Hydrator::list($data['bot_info'], \Bazzastyle\BazzaUserBot\Tl\Type\BotInfo::class) : null,
            pinned_msg_id: isset($data['pinned_msg_id']) ? (int) $data['pinned_msg_id'] : null,
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
            call: isset($data['call']) ? Hydrator::object($data['call'], \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class) : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
            groupcall_default_join_as: isset($data['groupcall_default_join_as']) ? Hydrator::object($data['groupcall_default_join_as'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            theme_emoticon: isset($data['theme_emoticon']) ? (string) $data['theme_emoticon'] : null,
            requests_pending: isset($data['requests_pending']) ? (int) $data['requests_pending'] : null,
            recent_requesters: isset($data['recent_requesters']) ? Hydrator::deep($data['recent_requesters']) : null,
            available_reactions: isset($data['available_reactions']) ? Hydrator::object($data['available_reactions'], \Bazzastyle\BazzaUserBot\Tl\Type\ChatReactions::class) : null,
            reactions_limit: isset($data['reactions_limit']) ? (int) $data['reactions_limit'] : null,
        );
    }
}
