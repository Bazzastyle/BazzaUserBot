<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A message was edited in a channel/supergroup
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateEditChannelMessage.html
 *
 * @param Type\Message $message The new message
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 */
final readonly class UpdateEditChannelMessage implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateEditChannelMessage';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Message $message,
        public int $pts,
        public int $pts_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            message: Hydrator::object($data['message'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Message::class),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
        );
    }
}
