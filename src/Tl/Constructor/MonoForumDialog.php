<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a monoforum topic ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/monoForumDialog.html
 *
 * @param Type\Peer $peer The peer associated to the topic, AKA the topic ID.
 * @param int $top_message The latest message ID
 * @param int $read_inbox_max_id Position up to which all incoming messages are read.
 * @param int $read_outbox_max_id Position up to which all outgoing messages are read.
 * @param int $unread_count Number of unread messages.
 * @param int $unread_reactions_count Number of unread reactions.
 * @param bool $unread_mark Whether this topic has a manually set (with
 *     [messages.markDialogUnread](https://docs.madelineproto.xyz/API_docs/methods/messages.markDialogUnread.html))
 *     unread mark.
 * @param bool $nopaid_messages_exception If set, an admin has exempted this peer from payment to
 *     send messages using
 *     [account.toggleNoPaidMessagesException](https://docs.madelineproto.xyz/API_docs/methods/account.toggleNoPaidMessagesException.html).
 * @param Type\DraftMessage|null $draft A pending message
 *     [draft](https://core.telegram.org/api/drafts).
 */
final readonly class MonoForumDialog implements \Bazzastyle\BazzaUserBot\Tl\Type\SavedDialog
{
    use ConstructorTrait;

    public const TL = 'monoForumDialog';
    public const FLAG_TRUE = ['unread_mark', 'nopaid_messages_exception'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $top_message,
        public int $read_inbox_max_id,
        public int $read_outbox_max_id,
        public int $unread_count,
        public int $unread_reactions_count,
        public bool $unread_mark = false,
        public bool $nopaid_messages_exception = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage $draft = null,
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
            unread_reactions_count: (int) ($data['unread_reactions_count'] ?? 0),
            unread_mark: (bool) ($data['unread_mark'] ?? false),
            nopaid_messages_exception: (bool) ($data['nopaid_messages_exception'] ?? false),
            draft: isset($data['draft']) ? Hydrator::object($data['draft'], \Bazzastyle\BazzaUserBot\Tl\Type\DraftMessage::class) : null,
        );
    }
}
