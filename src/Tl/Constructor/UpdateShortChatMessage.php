<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Shortened constructor containing info on one new incoming text message from a chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateShortChatMessage.html
 *
 * @param int $id ID of the message
 * @param int $from_id ID of the sender of the message
 * @param int $chat_id ID of the chat where the message was sent
 * @param string $message Message
 * @param int $pts [PTS](https://core.telegram.org/api/updates)
 * @param int $pts_count [PTS count](https://core.telegram.org/api/updates)
 * @param int $date [date](https://core.telegram.org/api/updates)
 * @param bool $out Whether the message is outgoing
 * @param bool $mentioned Whether we were mentioned in this message
 * @param bool $media_unread Whether the message contains some **unread** mentions
 * @param bool $silent If true, the message is a silent message, no notifications should be
 *     triggered
 * @param Type\MessageFwdHeader|null $fwd_from Info about a forwarded message
 * @param int|null $via_bot_id Info about the inline bot used to generate this message
 * @param Type\MessageReplyHeader|null $reply_to Reply (thread) information
 * @param list<Type\MessageEntity>|null $entities [Entities](https://core.telegram.org/api/entities)
 *     for styled text
 * @param int|null $ttl_period Time To Live of the message, once
 *     updateShortChatMessage.date+updateShortChatMessage.ttl_period ===
 *     time(), the message will be deleted on the server, and must be
 *     deleted locally as well.
 */
final readonly class UpdateShortChatMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates
{
    use ConstructorTrait;

    public const TL = 'updateShortChatMessage';
    public const FLAG_TRUE = ['out', 'mentioned', 'media_unread', 'silent'];

    public function __construct(
        public int $id,
        public int $from_id,
        public int $chat_id,
        public string $message,
        public int $pts,
        public int $pts_count,
        public int $date,
        public bool $out = false,
        public bool $mentioned = false,
        public bool $media_unread = false,
        public bool $silent = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageFwdHeader $fwd_from = null,
        public ?int $via_bot_id = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader $reply_to = null,
        public ?array $entities = null,
        public ?int $ttl_period = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            from_id: (int) ($data['from_id'] ?? 0),
            chat_id: (int) ($data['chat_id'] ?? 0),
            message: (string) ($data['message'] ?? ''),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            out: (bool) ($data['out'] ?? false),
            mentioned: (bool) ($data['mentioned'] ?? false),
            media_unread: (bool) ($data['media_unread'] ?? false),
            silent: (bool) ($data['silent'] ?? false),
            fwd_from: isset($data['fwd_from']) ? Hydrator::object($data['fwd_from'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageFwdHeader::class) : null,
            via_bot_id: isset($data['via_bot_id']) ? (int) $data['via_bot_id'] : null,
            reply_to: isset($data['reply_to']) ? Hydrator::object($data['reply_to'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageReplyHeader::class) : null,
            entities: isset($data['entities']) ? Hydrator::list($data['entities'], \Bazzastyle\BazzaUserBot\Tl\Type\MessageEntity::class) : null,
            ttl_period: isset($data['ttl_period']) ? (int) $data['ttl_period'] : null,
        );
    }
}
