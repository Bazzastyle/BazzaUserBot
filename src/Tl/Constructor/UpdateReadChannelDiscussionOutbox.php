<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Outgoing comments in a discussion thread were marked as read
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadChannelDiscussionOutbox.html
 *
 * @param int $channel_id [Supergroup ID](https://core.telegram.org/api/channel)
 * @param int $top_msg_id ID of the group message that started the
 *     [thread](https://core.telegram.org/api/threads)
 * @param int $read_max_id Message ID of latest read outgoing message for this
 *     [thread](https://core.telegram.org/api/threads)
 */
final readonly class UpdateReadChannelDiscussionOutbox implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadChannelDiscussionOutbox';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public int $top_msg_id,
        public int $read_max_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            top_msg_id: (int) ($data['top_msg_id'] ?? 0),
            read_max_id: (int) ($data['read_max_id'] ?? 0),
        );
    }
}
