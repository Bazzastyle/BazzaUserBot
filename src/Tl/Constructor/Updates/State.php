<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Updates;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Updates state.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updates.state.html
 *
 * @param int $pts Number of events occurred in a text box
 * @param int $qts Position in a sequence of updates in secret chats. For further details refer to
 *     article [secret chats](https://core.telegram.org/api/end-to-end)
 * @param int $date Date of condition
 * @param int $seq Number of sent updates
 * @param int $unread_count Number of unread messages
 */
final readonly class State implements \Bazzastyle\BazzaUserBot\Tl\Type\Updates\State
{
    use ConstructorTrait;

    public const TL = 'updates.state';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $pts,
        public int $qts,
        public int $date,
        public int $seq,
        public int $unread_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
            qts: (int) ($data['qts'] ?? 0),
            date: (int) ($data['date'] ?? 0),
            seq: (int) ($data['seq'] ?? 0),
            unread_count: (int) ($data['unread_count'] ?? 0),
        );
    }
}
