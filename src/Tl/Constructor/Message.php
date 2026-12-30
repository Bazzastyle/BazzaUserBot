<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A message
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/message.html
 *
 * @param int $id ID of the message
 * @param Type\Peer $peer_id Peer ID, the chat where this message was sent
 * @param int $date Date of the message
 * @param string $message The message
 * @param bool $out Is this an outgoing message
 * @param bool $mentioned Whether we were [mentioned](https://core.telegram.org/api/mentions) in
 *     this message
 * @param bool $media_unread Whether there are unread media attachments in this message
 * @param bool $silent Whether this is a silent message (no notification triggered)
 * @param bool $post Whether this is a channel post
 * @param bool $from_scheduled Whether this is a [scheduled
 *     message](https://core.telegram.org/api/scheduled-messages)
 * @param bool $legacy This is a legacy message: it has to be refetched with the new layer
 * @param bool $edit_hide Whether the message should be shown as not modified to the user, even if
 *     an edit date is present
 * @param bool $pinned Whether this message is [pinned](https://core.telegram.org/api/pin)
 * @param bool $noforwards Whether this message is
 *     [protected](https://telegram.org/blog/protected-content-delete-by-date-and-more)
 *     and thus cannot be forwarded; clients should also prevent users from
 *     saving attached media (i.e. videos should only be streamed, photos should
 *     be kept in RAM, et cetera).
 * @param bool $invert_media If set, any eventual webpage preview will be shown on top of the
 *     message instead of at the bottom.
 * @param bool $offline
 * @param bool $video_processing_pending
 * @param bool $paid_suggested_post_stars
 * @param bool $paid_suggested_post_ton
 * @param bool $transcribed
 * @param Type\Peer|null $from_id ID of the sender of the message
 * @param int|null $from_boosts_applied Supergroups only, contains the number of
 *     [boosts](https://core.telegram.org/api/boost) this user has
 *     given the current supergroup, and should be shown in the UI
 *     in the header of the message. Only present for incoming
 *     messages from non-anonymous supergroup members that have
 *     boosted the supergroup. Note that this counter should be
 *     locally overridden for non-anonymous *outgoing* messages,
 *     according to the current value of
 *     [channelFull](https://docs.madelineproto.xyz/API_docs/constructors/channelFull.html).`boosts_applied`,
 *     to ensure the value is correct even for messages sent by the
 *     current user before a supergroup was boosted (or after a
 *     boost has expired or the number of boosts has changed); do
 *     not update this value for incoming messages from other
 *     users, even if their boosts have changed.
 * @param string|null $from_rank
 * @param Type\Peer|null $saved_peer_id Messages from a [saved messages dialog
 *     »](https://core.telegram.org/api/saved-messages) will have
 *     `peer`=[inputPeerSelf](https://docs.madelineproto.xyz/API_docs/constructors/inputPeerSelf.html)
 *     and the `saved_peer_id` flag set to the ID of the saved
 *     dialog. Messages from a [monoforum
 *     »](https://core.telegram.org/api/monoforum) will have
 *     `peer`=ID of the monoforum and the `saved_peer_id` flag set
 *     to the ID of a topic.
 * @param Type\MessageFwdHeader|null $fwd_from Info about forwarded messages
 * @param int|null $via_bot_id ID of the inline bot that generated the message
 * @param int|null $via_business_bot_id
 * @param Type\Peer|null $guestchat_via_from
 * @param Type\MessageReplyHeader|null $reply_to Reply information
 * @param list<Type\TranscriptionTimestamp>|null $transcription_timestamps
 * @param Type\MessageMedia|null $media Media attachment
 * @param Type\ReplyMarkup|null $reply_markup Reply markup (bot/inline keyboards)
 * @param list<Type\MessageEntity>|null $entities Message
 *     [entities](https://core.telegram.org/api/entities)
 *     for styled text
 * @param int|null $views View count for channel posts
 * @param int|null $forwards Forward counter
 * @param Type\MessageReplies|null $replies Info about [post comments (for channels) or message
 *     replies (for
 *     groups)](https://core.telegram.org/api/threads)
 * @param int|null $edit_date Last edit date of this message
 * @param string|null $post_author Name of the author of this message for channel posts (with
 *     signatures enabled)
 * @param int|null $grouped_id Multiple media messages sent using
 *     [messages.sendMultiMedia](https://docs.madelineproto.xyz/API_docs/methods/messages.sendMultiMedia.html)
 *     with the same grouped ID indicate an [album or media
 *     group](https://core.telegram.org/api/files#albums-grouped-media)
 * @param Type\MessageReactions|null $reactions Reactions to this message
 * @param list<Type\RestrictionReason>|null $restriction_reason Contains the reason why access to
 *     this message must be restricted.
 * @param int|null $ttl_period Time To Live of the message, once message.date+message.ttl_period ===
 *     time(), the message will be deleted on the server, and must be
 *     deleted locally as well.
 * @param int|null $quick_reply_shortcut_id If set, this message is a [quick reply shortcut message
 *     »](https://core.telegram.org/api/business#quick-reply-shortcuts)
 *     (note that quick reply shortcut messages *sent* to a
 *     private chat will *not* have this field set).
 * @param int|null $effect
 * @param Type\FactCheck|null $factcheck
 * @param int|null $report_delivery_until_date
 * @param int|null $paid_message_stars
 * @param Type\SuggestedPost|null $suggested_post
 * @param int|null $schedule_repeat_period
 * @param string|null $summary_from_language
 * @param Type\RichMessage|null $rich_message
 */
final readonly class Message implements \Bazzastyle\BazzaUserBot\Tl\Type\Message
{
    use ConstructorTrait;

    public const TL = 'message';
    public const FLAG_TRUE = ['out', 'mentioned', 'media_unread', 'silent', 'post', 'from_scheduled', 'legacy', 'edit_hide', 'pinned', 'noforwards', 'invert_media', 'offline', 'video_processing_pending', 'paid_suggested_post_stars', 'paid_suggested_post_ton', 'transcribed'];

    public function __construct(
        public int $id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer_id,
        public int $date,
        public string $message,
        public bool $out = false,
        public bool $mentioned = false,
        public bool $media_unread = false,
        public bool $silent = false,
        public bool $post = false,
        public bool $from_scheduled = false,
        public bool $legacy = false,
        public bool $edit_hide = false,
        public bool $pinned = false,
        public bool $noforwards = false,
        public bool $invert_media = false,
        public bool $offline = false,
        public bool $video_processing_pending = false,
        public bool $paid_suggested_post_stars = false,
        public bool $paid_suggested_post_ton = false,
        public bool $transcribed = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id = null,
        public ?int $from_boosts_applied = null,
        public ?string $from_rank = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $saved_peer_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageFwdHeader $fwd_from = null,
        public ?int $via_bot_id = null,
        public ?int $via_business_bot_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $guestchat_via_from = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader $reply_to = null,
        public ?array $transcription_timestamps = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $media = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup $reply_markup = null,
        public ?array $entities = null,
        public ?int $views = null,
        public ?int $forwards = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReplies $replies = null,
        public ?int $edit_date = null,
        public ?string $post_author = null,
        public ?int $grouped_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReactions $reactions = null,
        public ?array $restriction_reason = null,
        public ?int $ttl_period = null,
        public ?int $quick_reply_shortcut_id = null,
        public ?int $effect = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\FactCheck $factcheck = null,
        public ?int $report_delivery_until_date = null,
        public ?int $paid_message_stars = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost $suggested_post = null,
        public ?int $schedule_repeat_period = null,
        public ?string $summary_from_language = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\RichMessage $rich_message = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            peer_id: Hydrator::object($data['peer_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            date: (int) ($data['date'] ?? 0),
            message: (string) ($data['message'] ?? ''),
            out: (bool) ($data['out'] ?? false),
            mentioned: (bool) ($data['mentioned'] ?? false),
            media_unread: (bool) ($data['media_unread'] ?? false),
            silent: (bool) ($data['silent'] ?? false),
            post: (bool) ($data['post'] ?? false),
            from_scheduled: (bool) ($data['from_scheduled'] ?? false),
            legacy: (bool) ($data['legacy'] ?? false),
            edit_hide: (bool) ($data['edit_hide'] ?? false),
            pinned: (bool) ($data['pinned'] ?? false),
            noforwards: (bool) ($data['noforwards'] ?? false),
            invert_media: (bool) ($data['invert_media'] ?? false),
            offline: (bool) ($data['offline'] ?? false),
            video_processing_pending: (bool) ($data['video_processing_pending'] ?? false),
            paid_suggested_post_stars: (bool) ($data['paid_suggested_post_stars'] ?? false),
            paid_suggested_post_ton: (bool) ($data['paid_suggested_post_ton'] ?? false),
            transcribed: (bool) ($data['transcribed'] ?? false),
            from_id: isset($data['from_id']) ? Hydrator::object($data['from_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            from_boosts_applied: isset($data['from_boosts_applied']) ? (int) $data['from_boosts_applied'] : null,
            from_rank: isset($data['from_rank']) ? (string) $data['from_rank'] : null,
            saved_peer_id: isset($data['saved_peer_id']) ? Hydrator::object($data['saved_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            fwd_from: isset($data['fwd_from']) ? Hydrator::object($data['fwd_from'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageFwdHeader::class) : null,
            via_bot_id: isset($data['via_bot_id']) ? (int) $data['via_bot_id'] : null,
            via_business_bot_id: isset($data['via_business_bot_id']) ? (int) $data['via_business_bot_id'] : null,
            guestchat_via_from: isset($data['guestchat_via_from']) ? Hydrator::object($data['guestchat_via_from'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            reply_to: isset($data['reply_to']) ? Hydrator::object($data['reply_to'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader::class) : null,
            transcription_timestamps: isset($data['transcription_timestamps']) ? Hydrator::list($data['transcription_timestamps'], \Bazzastyle\BazzaUserBot\Tl\Type\TranscriptionTimestamp::class) : null,
            media: isset($data['media']) ? Hydrator::object($data['media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
            reply_markup: isset($data['reply_markup']) ? Hydrator::object($data['reply_markup'], \Bazzastyle\BazzaUserBot\Tl\Type\ReplyMarkup::class) : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            views: isset($data['views']) ? (int) $data['views'] : null,
            forwards: isset($data['forwards']) ? (int) $data['forwards'] : null,
            replies: isset($data['replies']) ? Hydrator::object($data['replies'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplies::class) : null,
            edit_date: isset($data['edit_date']) ? (int) $data['edit_date'] : null,
            post_author: isset($data['post_author']) ? (string) $data['post_author'] : null,
            grouped_id: isset($data['grouped_id']) ? (int) $data['grouped_id'] : null,
            reactions: isset($data['reactions']) ? Hydrator::object($data['reactions'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReactions::class) : null,
            restriction_reason: isset($data['restriction_reason']) ? Hydrator::list($data['restriction_reason'], \Bazzastyle\BazzaUserBot\Tl\Type\RestrictionReason::class) : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
            quick_reply_shortcut_id: isset($data['quick_reply_shortcut_id']) ? (int) $data['quick_reply_shortcut_id'] : null,
            effect: isset($data['effect']) ? (int) $data['effect'] : null,
            factcheck: isset($data['factcheck']) ? Hydrator::object($data['factcheck'], \Bazzastyle\BazzaUserBot\Tl\Type\FactCheck::class) : null,
            report_delivery_until_date: isset($data['report_delivery_until_date']) ? (int) $data['report_delivery_until_date'] : null,
            paid_message_stars: isset($data['paid_message_stars']) ? (int) $data['paid_message_stars'] : null,
            suggested_post: isset($data['suggested_post']) ? Hydrator::object($data['suggested_post'], \Bazzastyle\BazzaUserBot\Tl\Type\SuggestedPost::class) : null,
            schedule_repeat_period: isset($data['schedule_repeat_period']) ? (int) $data['schedule_repeat_period'] : null,
            summary_from_language: isset($data['summary_from_language']) ? (string) $data['summary_from_language'] : null,
            rich_message: isset($data['rich_message']) ? Hydrator::object($data['rich_message'], \Bazzastyle\BazzaUserBot\Tl\Type\RichMessage::class) : null,
        );
    }
}
