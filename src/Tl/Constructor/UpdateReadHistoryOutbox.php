<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Outgoing messages were read
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadHistoryOutbox.html
 *
 * @param Type\Peer $peer Peer
 * @param int $max_id Maximum ID of read outgoing messages
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 */
final readonly class UpdateReadHistoryOutbox implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadHistoryOutbox';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public int $max_id,
        public int $pts,
        public int $pts_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            max_id: (int) ($data['max_id'] ?? 0),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
        );
    }
}
