<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stories;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains the number of available active story slots (equal to the value of the
 *     story_expiring_limit_* client configuration parameter minus the number of currently active
 *     stories).
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stories.canSendStoryCount.html
 *
 * @param int $count_remains Remaining active story slots.
 */
final readonly class CanSendStoryCount implements \Bazzastyle\BazzaUserBot\Tl\Type\Stories\CanSendStoryCount
{
    use ConstructorTrait;

    public const TL = 'stories.canSendStoryCount';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $count_remains,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            count_remains: (int) ($data['count_remains'] ?? 0),
        );
    }
}
