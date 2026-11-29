<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Messages;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Messages found and affected by changes
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messages.affectedFoundMessages.html
 *
 * @param int $pts [Event count after generation](https://core.telegram.org/api/updates)
 * @param int $pts_count [Number of events that were
 *     generated](https://core.telegram.org/api/updates)
 * @param int $offset If bigger than zero, the request must be repeated to remove more messages
 * @param list<int> $messages Affected message IDs
 */
final readonly class AffectedFoundMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Messages\AffectedFoundMessages
{
    use ConstructorTrait;

    public const TL = 'messages.affectedFoundMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $pts,
        public int $pts_count,
        public int $offset,
        public array $messages,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
            offset: (int) ($data['offset'] ?? 0),
            messages: (array) Hydrator::deep($data['messages'] ?? []),
        );
    }
}
