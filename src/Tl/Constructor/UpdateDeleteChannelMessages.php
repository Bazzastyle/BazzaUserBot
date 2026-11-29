<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Some messages in a supergroup/channel were deleted
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDeleteChannelMessages.html
 *
 * @param int $channel_id Channel ID
 * @param list<int> $messages IDs of messages that were deleted
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 */
final readonly class UpdateDeleteChannelMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDeleteChannelMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public array $messages,
        public int $pts,
        public int $pts_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            messages: (array) Hydrator::deep($data['messages'] ?? []),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
        );
    }
}
