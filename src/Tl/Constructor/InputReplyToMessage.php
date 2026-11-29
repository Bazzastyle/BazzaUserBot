<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Reply to a message.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputReplyToMessage.html
 *
 * @param int $reply_to_msg_id The message ID to reply to.
 * @param int|null $top_msg_id This field must contain the topic ID **only** when replying to
 *     messages in forum topics different from the "General" topic (i.e.
 *     `reply_to_msg_id` is set and `reply_to_msg_id != topicID` and
 *     `topicID != 1`). If the replied-to message is deleted before the
 *     method finishes execution, the value in this field will be used to
 *     send the message to the correct topic, instead of the "General"
 *     topic.
 * @param Type\InputPeer|null $reply_to_peer_id Used to reply to messages sent to another chat
 *     (specified here), can only be used for
 *     non-`protected` chats and messages.
 * @param string|null $quote_text Used to quote-reply to only a certain section (specified here) of
 *     the original message. The maximum UTF-8 length for quotes is
 *     specified in the
 *     [quote_length_max](https://core.telegram.org/api/config#quote-length-max)
 *     config key.
 * @param list<Type\MessageEntity>|null $quote_entities [Message entities for styled
 *     text](https://core.telegram.org/api/entities)
 *     from the `quote_text` field.
 * @param int|null $quote_offset Offset of the message `quote_text` within the original message (in
 *     [UTF-16 code
 *     units](https://core.telegram.org/api/entities#entity-length)).
 * @param Type\InputPeer|null $monoforum_peer_id Must be set to the ID of the topic when replying to
 *     a message within a [monoforum
 *     topic](https://core.telegram.org/api/monoforum).
 * @param int|null $todo_item_id Can be set to reply to the specified item of a [todo list
 *     »](https://core.telegram.org/api/todo).
 * @param string|null $poll_option
 * @param list<Type\RichText>|null $quote_rich
 */
final readonly class InputReplyToMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\InputReplyTo
{
    use ConstructorTrait;

    public const TL = 'inputReplyToMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $reply_to_msg_id,
        public ?int $top_msg_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $reply_to_peer_id = null,
        public ?string $quote_text = null,
        public ?array $quote_entities = null,
        public ?int $quote_offset = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $monoforum_peer_id = null,
        public ?int $todo_item_id = null,
        public ?string $poll_option = null,
        public ?array $quote_rich = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            reply_to_msg_id: (int) ($data['reply_to_msg_id'] ?? 0),
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
            reply_to_peer_id: isset($data['reply_to_peer_id']) ? Hydrator::object($data['reply_to_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class) : null,
            quote_text: isset($data['quote_text']) ? (string) $data['quote_text'] : null,
            quote_entities: isset($data['quote_entities']) ? Hydrator::list($data['quote_entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            quote_offset: isset($data['quote_offset']) ? (int) $data['quote_offset'] : null,
            monoforum_peer_id: isset($data['monoforum_peer_id']) ? Hydrator::object($data['monoforum_peer_id'], \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class) : null,
            todo_item_id: isset($data['todo_item_id']) ? (int) $data['todo_item_id'] : null,
            poll_option: isset($data['poll_option']) ? (string) $data['poll_option'] : null,
            quote_rich: isset($data['quote_rich']) ? Hydrator::list($data['quote_rich'], \Bazzastyle\BazzaUserBot\Tl\Type\RichText::class) : null,
        );
    }
}
