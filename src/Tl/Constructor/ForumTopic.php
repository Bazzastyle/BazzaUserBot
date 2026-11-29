<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a forum topic.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/forumTopic.html
 *
 * @param int $id [Topic ID](https://core.telegram.org/api/forum#forum-topics)
 * @param int $date Topic creation date
 * @param Type\Peer $peer
 * @param string $title Topic title
 * @param int $icon_color If no custom emoji icon is specified, specifies the color of the fallback
 *     topic icon (RGB), one of `0x6FB9F0`, `0xFFD67E`, `0xCB86DB`, `0x8EEE98`,
 *     `0xFF93B2`, or `0xFB6F5F`.
 * @param int $top_message ID of the last message that was sent to this topic
 * @param int $read_inbox_max_id Position up to which all incoming messages are read.
 * @param int $read_outbox_max_id Position up to which all outgoing messages are read.
 * @param int $unread_count Number of unread messages
 * @param int $unread_mentions_count Number of [unread
 *     mentions](https://core.telegram.org/api/mentions)
 * @param int $unread_reactions_count Number of unread reactions to messages you sent
 * @param int $unread_poll_votes_count
 * @param Type\Peer $from_id ID of the peer that created the topic
 * @param Type\PeerNotifySettings $notify_settings Notification settings
 * @param bool $my Whether the topic was created by the current user
 * @param bool $closed Whether the topic is closed (no messages can be sent to it)
 * @param bool $pinned Whether the topic is pinned
 * @param bool $short Whether this constructor is a reduced version of the full topic information.
 *     If set, only the `my`, `closed`, `id`, `date`, `title`, `icon_color`,
 *     `icon_emoji_id` and `from_id` parameters will contain valid information.
 *     Reduced info is usually only returned in topic-related [admin log events
 *     »](https://core.telegram.org/api/recent-actions) and in the
 *     [messages.channelMessages](https://docs.madelineproto.xyz/API_docs/constructors/messages.channelMessages.html)
 *     constructor: if needed, full information can be fetched using
 *     [channels.getForumTopicsByID](https://docs.madelineproto.xyz/API_docs/methods/channels.getForumTopicsByID.html).
 * @param bool $hidden Whether the topic is hidden (only valid for the "General" topic, `id=1`)
 * @param bool $title_missing
 * @param int|null $icon_emoji_id ID of the [custom
 *     emoji](https://core.telegram.org/api/custom-emoji) used as topic
 *     icon.
 * @param Type\DraftMessage|null $draft Message [draft](https://core.telegram.org/api/drafts)
 */
final readonly class ForumTopic implements \Bazzastyle\BazzaUserBot\Tl\Type\ForumTopic
{
    use ConstructorTrait;

    public const TL = 'forumTopic';
    public const FLAG_TRUE = ['my', 'closed', 'pinned', 'short', 'hidden', 'title_missing'];

    public function __construct(
        public int $id,
        public int $date,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public string $title,
        public int $icon_color,
        public int $top_message,
        public int $read_inbox_max_id,
        public int $read_outbox_max_id,
        public int $unread_count,
        public int $unread_mentions_count,
        public int $unread_reactions_count,
        public int $unread_poll_votes_count,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $from_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings,
        public bool $my = false,
        public bool $closed = false,
        public bool $pinned = false,
        public bool $short = false,
        public bool $hidden = false,
        public bool $title_missing = false,
        public ?int $icon_emoji_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage $draft = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            title: (string) ($data['title'] ?? ''),
            icon_color: (int) ($data['icon_color'] ?? 0),
            top_message: (int) ($data['top_message'] ?? 0),
            read_inbox_max_id: (int) ($data['read_inbox_max_id'] ?? 0),
            read_outbox_max_id: (int) ($data['read_outbox_max_id'] ?? 0),
            unread_count: (int) ($data['unread_count'] ?? 0),
            unread_mentions_count: (int) ($data['unread_mentions_count'] ?? 0),
            unread_reactions_count: (int) ($data['unread_reactions_count'] ?? 0),
            unread_poll_votes_count: (int) ($data['unread_poll_votes_count'] ?? 0),
            from_id: Hydrator::object($data['from_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            notify_settings: Hydrator::object($data['notify_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class),
            my: (bool) ($data['my'] ?? false),
            closed: (bool) ($data['closed'] ?? false),
            pinned: (bool) ($data['pinned'] ?? false),
            short: (bool) ($data['short'] ?? false),
            hidden: (bool) ($data['hidden'] ?? false),
            title_missing: (bool) ($data['title_missing'] ?? false),
            icon_emoji_id: isset($data['icon_emoji_id']) ? (int) $data['icon_emoji_id'] : null,
            draft: isset($data['draft']) ? Hydrator::object($data['draft'], \Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage::class) : null,
        );
    }
}
