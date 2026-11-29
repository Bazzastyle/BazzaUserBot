<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message replies and thread information
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageReplyHeader.html
 *
 * @param bool $reply_to_scheduled This is a reply to a scheduled message.
 * @param bool $forum_topic Whether this message was sent in a [forum
 *     topic](https://core.telegram.org/api/forum#forum-topics) (except for the
 *     General topic).
 * @param bool $quote Whether this message is quoting a part of another message.
 * @param bool $reply_to_ephemeral
 * @param int|null $reply_to_msg_id ID of message to which this message is replying
 * @param Type\Peer|null $reply_to_peer_id For replies sent in [channel discussion
 *     threads](https://core.telegram.org/api/threads) of which
 *     the current user is not a member, the discussion group ID
 * @param Type\MessageFwdHeader|null $reply_from When replying to a message sent by a certain peer
 *     to another chat, contains info about the peer that
 *     originally sent the message to that other chat.
 * @param Type\MessageMedia|null $reply_media When replying to a media sent by a certain peer to
 *     another chat, contains the media of the replied-to
 *     message.
 * @param int|null $reply_to_top_id ID of the message that started this [message
 *     thread](https://core.telegram.org/api/threads)
 * @param string|null $quote_text Used to quote-reply to only a certain section (specified here) of
 *     the original message.
 * @param list<Type\MessageEntity>|null $quote_entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 *     from the `quote_text` field.
 * @param int|null $quote_offset Offset of the message `quote_text` within the original message (in
 *     [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length)).
 * @param int|null $todo_item_id Can be set to reply to the specified item of a [todo list
 *     »](https://core.telegram.org/api/todo).
 * @param string|null $poll_option
 * @param list<Type\RichText>|null $quote_rich
 */
final readonly class MessageReplyHeader implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader
{
    use ConstructorTrait;

    public const TL = 'messageReplyHeader';
    public const FLAG_TRUE = ['reply_to_scheduled', 'forum_topic', 'quote', 'reply_to_ephemeral'];

    public function __construct(
        public bool $reply_to_scheduled = false,
        public bool $forum_topic = false,
        public bool $quote = false,
        public bool $reply_to_ephemeral = false,
        public ?int $reply_to_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Peer $reply_to_peer_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageFwdHeader $reply_from = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia $reply_media = null,
        public ?int $reply_to_top_id = null,
        public ?string $quote_text = null,
        public ?array $quote_entities = null,
        public ?int $quote_offset = null,
        public ?int $todo_item_id = null,
        public ?string $poll_option = null,
        public ?array $quote_rich = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reply_to_scheduled: (bool) ($data['reply_to_scheduled'] ?? false),
            forum_topic: (bool) ($data['forum_topic'] ?? false),
            quote: (bool) ($data['quote'] ?? false),
            reply_to_ephemeral: (bool) ($data['reply_to_ephemeral'] ?? false),
            reply_to_msg_id: isset($data['reply_to_msg_id']) ? (int) $data['reply_to_msg_id'] : null,
            reply_to_peer_id: isset($data['reply_to_peer_id']) ? Hydrator::object($data['reply_to_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class) : null,
            reply_from: isset($data['reply_from']) ? Hydrator::object($data['reply_from'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageFwdHeader::class) : null,
            reply_media: isset($data['reply_media']) ? Hydrator::object($data['reply_media'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageMedia::class) : null,
            reply_to_top_id: isset($data['reply_to_top_id']) ? (int) $data['reply_to_top_id'] : null,
            quote_text: isset($data['quote_text']) ? (string) $data['quote_text'] : null,
            quote_entities: isset($data['quote_entities']) ? Hydrator::list($data['quote_entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            quote_offset: isset($data['quote_offset']) ? (int) $data['quote_offset'] : null,
            todo_item_id: isset($data['todo_item_id']) ? (int) $data['todo_item_id'] : null,
            poll_option: isset($data['poll_option']) ? (string) $data['poll_option'] : null,
            quote_rich: isset($data['quote_rich']) ? Hydrator::list($data['quote_rich'], \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class) : null,
        );
    }
}
