<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incoming comments in a discussion thread were marked as read
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadChannelDiscussionInbox.html
 *
 * @param int $channel_id [Discussion group ID](https://core.telegram.org/api/channel)
 * @param int $top_msg_id ID of the group message that started the
 *     [thread](https://core.telegram.org/api/threads) (message in linked
 *     discussion group)
 * @param int $read_max_id Message ID of latest read incoming message for this
 *     [thread](https://core.telegram.org/api/threads)
 * @param int|null $broadcast_id If set, contains the ID of the
 *     [channel](https://core.telegram.org/api/channel) that contains the
 *     post that started the [comment
 *     thread](https://core.telegram.org/api/threads) in the discussion
 *     group (`channel_id`)
 * @param int|null $broadcast_post If set, contains the ID of the channel post that started the
 *     [comment thread](https://core.telegram.org/api/threads)
 */
final readonly class UpdateReadChannelDiscussionInbox implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadChannelDiscussionInbox';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public int $top_msg_id,
        public int $read_max_id,
        public ?int $broadcast_id = null,
        public ?int $broadcast_post = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            top_msg_id: (int) ($data['top_msg_id'] ?? 0),
            read_max_id: (int) ($data['read_max_id'] ?? 0),
            broadcast_id: isset($data['broadcast_id']) ? (int) $data['broadcast_id'] : null,
            broadcast_post: isset($data['broadcast_post']) ? (int) $data['broadcast_post'] : null,
        );
    }
}
