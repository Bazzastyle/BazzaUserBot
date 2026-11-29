<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incoming messages were read
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadHistoryInbox.html
 *
 * @param Type\Peer $peer Peer
 * @param int $max_id Maximum ID of messages read
 * @param int $still_unread_count Number of messages that are still unread
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 * @param int|null $top_msg_id
 */
final readonly class UpdateReadHistoryInbox implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadHistoryInbox';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $max_id,
        public int $still_unread_count,
        public int $pts,
        public int $pts_count,
        public ?int $folder_id = null,
        public ?int $top_msg_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            max_id: (int) ($data['max_id'] ?? 0),
            still_unread_count: (int) ($data['still_unread_count'] ?? 0),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
            top_msg_id: isset($data['top_msg_id']) ? (int) $data['top_msg_id'] : null,
        );
    }
}
