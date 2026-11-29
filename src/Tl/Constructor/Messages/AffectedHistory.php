<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Affected part of communication history with the user or in a chat.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.affectedHistory.html
 *
 * @param int $pts Number of events occurred in a text box
 * @param int $pts_count Number of affected events
 * @param int $offset If a parameter contains positive value, it is necessary to repeat the method
 *     call using the given value; during the proceeding of all the history the value
 *     itself shall gradually decrease
 */
final readonly class AffectedHistory implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedHistory
{
    use ConstructorTrait;

    public const TL = 'messages.affectedHistory';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $pts,
        public int $pts_count,
        public int $offset,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            offset: (int) ($data['offset'] ?? 0),
        );
    }
}
