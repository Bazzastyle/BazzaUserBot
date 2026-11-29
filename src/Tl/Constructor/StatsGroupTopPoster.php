<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about an active user in a supergroup
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsGroupTopPoster.html
 *
 * @param int $user_id User ID
 * @param int $messages Number of messages for [statistics](https://core.telegram.org/api/stats)
 *     period in consideration
 * @param int $avg_chars Average number of characters per message
 */
final readonly class StatsGroupTopPoster implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsGroupTopPoster
{
    use ConstructorTrait;

    public const TL = 'statsGroupTopPoster';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $messages,
        public int $avg_chars,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            messages: (int) ($data['messages'] ?? 0),
            avg_chars: (int) ($data['avg_chars'] ?? 0),
        );
    }
}
