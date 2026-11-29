<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Some messages were pinned in a chat
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updatePinnedMessages.html
 *
 * @param Type\Peer $peer Peer
 * @param list<int> $messages Message IDs
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 * @param bool $pinned Whether the messages were pinned or unpinned
 */
final readonly class UpdatePinnedMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updatePinnedMessages';
    public const FLAG_TRUE = ['pinned'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Peer $peer,
        public array $messages,
        public int $pts,
        public int $pts_count,
        public bool $pinned = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            peer: Hydrator::object($data['peer'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Peer::class),
            messages: (array) Hydrator::deep($data['messages'] ?? []),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            pinned: (bool) ($data['pinned'] ?? false),
        );
    }
}
