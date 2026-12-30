<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/dialog.html
 *
 * @param Type\Peer $peer The chat
 * @param int $top_message The latest message ID
 * @param int $read_inbox_max_id Position up to which all incoming messages are read.
 * @param int $read_outbox_max_id Position up to which all outgoing messages are read.
 * @param int $unread_count Number of unread messages
 * @param int $unread_mentions_count Number of [unread
 *     mentions](https://core.telegram.org/api/mentions)
 * @param int $unread_reactions_count Number of unread reactions to messages you sent
 * @param int $unread_poll_votes_count
 * @param Type\PeerNotifySettings $notify_settings Notification settings
 * @param bool $pinned Is the dialog pinned
 * @param bool $unread_mark Whether the chat was manually marked as unread
 * @param bool $view_forum_as_messages Users may also choose to display messages from all topics of
 *     a [forum](https://core.telegram.org/api/forum) as if they
 *     were sent to a normal group, using a "View as messages"
 *     setting in the local client. This setting only affects the
 *     current account, and is synced to other logged in sessions
 *     using the
 *     [channels.toggleViewForumAsMessages](https://docs.madelineproto.xyz/API_docs/methods/channels.toggleViewForumAsMessages.html)
 *     method; invoking this method will update the value of this
 *     flag.
 * @param bool $spam
 * @param int|null $pts [PTS](https://core.telegram.org/api/updates)
 * @param Type\DraftMessage|null $draft Message [draft](https://core.telegram.org/api/drafts)
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 * @param int|null $ttl_period Time-to-live of all messages sent in this dialog
 */
final readonly class Dialog implements \Bazzastyle\BazzaUserBot\Tl\Type\Dialog
{
    use ConstructorTrait;

    public const TL = 'dialog';
    public const FLAG_TRUE = ['pinned', 'unread_mark', 'view_forum_as_messages', 'spam'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $top_message,
        public int $read_inbox_max_id,
        public int $read_outbox_max_id,
        public int $unread_count,
        public int $unread_mentions_count,
        public int $unread_reactions_count,
        public int $unread_poll_votes_count,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings $notify_settings,
        public bool $pinned = false,
        public bool $unread_mark = false,
        public bool $view_forum_as_messages = false,
        public bool $spam = false,
        public ?int $pts = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage $draft = null,
        public ?int $folder_id = null,
        public ?int $ttl_period = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            top_message: (int) ($data['top_message'] ?? 0),
            read_inbox_max_id: (int) ($data['read_inbox_max_id'] ?? 0),
            read_outbox_max_id: (int) ($data['read_outbox_max_id'] ?? 0),
            unread_count: (int) ($data['unread_count'] ?? 0),
            unread_mentions_count: (int) ($data['unread_mentions_count'] ?? 0),
            unread_reactions_count: (int) ($data['unread_reactions_count'] ?? 0),
            unread_poll_votes_count: (int) ($data['unread_poll_votes_count'] ?? 0),
            notify_settings: Hydrator::object($data['notify_settings'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PeerNotifySettings::class),
            pinned: (bool) ($data['pinned'] ?? false),
            unread_mark: (bool) ($data['unread_mark'] ?? false),
            view_forum_as_messages: (bool) ($data['view_forum_as_messages'] ?? false),
            spam: (bool) ($data['spam'] ?? false),
            pts: isset($data['pts']) ? (int) $data['pts'] : null,
            draft: isset($data['draft']) ? Hydrator::object($data['draft'], \Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage::class) : null,
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
        );
    }
}
