<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Messages were deleted.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateDeleteMessages.html
 *
 * @param list<int> $messages List of identifiers of deleted messages
 * @param int $pts New quality of actions in a message box
 * @param int $pts_count Number of generated [events](https://core.telegram.org/api/updates)
 */
final readonly class UpdateDeleteMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateDeleteMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $messages,
        public int $pts,
        public int $pts_count,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            messages: (array) Hydrator::deep($data['messages'] ?? []),
            pts: (int) ($data['pts'] ?? 0),
            pts_count: (int) ($data['pts_count'] ?? 0),
        );
    }
}
