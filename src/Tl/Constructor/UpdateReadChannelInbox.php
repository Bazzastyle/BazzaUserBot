<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Incoming messages in a channel/supergroup were read
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadChannelInbox.html
 *
 * @param int $channel_id Channel/supergroup ID
 * @param int $max_id Position up to which all incoming messages are read.
 * @param int $still_unread_count Count of messages weren't read yet
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int|null $folder_id [Peer folder ID, for more info click
 *     here](https://core.telegram.org/api/folders#peer-folders)
 */
final readonly class UpdateReadChannelInbox implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadChannelInbox';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public int $max_id,
        public int $still_unread_count,
        public int $pts,
        public ?int $folder_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            max_id: (int) ($data['max_id'] ?? 0),
            still_unread_count: (int) ($data['still_unread_count'] ?? 0),
            pts: (int) ($data['pts'] ?? 0),
            folder_id: isset($data['folder_id']) ? (int) $data['folder_id'] : null,
        );
    }
}
