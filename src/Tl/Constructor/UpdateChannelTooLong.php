<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * There are new updates in the specified channel, the client must fetch them.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelTooLong.html
 *
 * @param int $channel_id The channel
 * @param int|null $pts The [PTS](https://core.telegram.org/api/updates).
 * @param int|null $last_msg_id
 * @param int|null $last_msg_date
 * @param Type\Message|null $last_message
 * @param int|null $read_inbox_max_id
 * @param int|null $read_outbox_max_id
 */
final readonly class UpdateChannelTooLong implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelTooLong';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public ?int $pts = null,
        public ?int $last_msg_id = null,
        public ?int $last_msg_date = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\Message $last_message = null,
        public ?int $read_inbox_max_id = null,
        public ?int $read_outbox_max_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            pts: isset($data['pts']) ? (int) $data['pts'] : null,
            last_msg_id: isset($data['last_msg_id']) ? (int) $data['last_msg_id'] : null,
            last_msg_date: isset($data['last_msg_date']) ? (int) $data['last_msg_date'] : null,
            last_message: isset($data['last_message']) ? Hydrator::object($data['last_message'], \Bazzastyle\BazzaUserBot\Tl\Type\Message::class) : null,
            read_inbox_max_id: isset($data['read_inbox_max_id']) ? (int) $data['read_inbox_max_id'] : null,
            read_outbox_max_id: isset($data['read_outbox_max_id']) ? (int) $data['read_outbox_max_id'] : null,
        );
    }
}
