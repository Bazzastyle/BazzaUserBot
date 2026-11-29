<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about an active admin in a supergroup
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsGroupTopAdmin.html
 *
 * @param int $user_id User ID
 * @param int $deleted Number of deleted messages for
 *     [statistics](https://core.telegram.org/api/stats) period in consideration
 * @param int $kicked Number of kicked users for [statistics](https://core.telegram.org/api/stats)
 *     period in consideration
 * @param int $banned Number of banned users for [statistics](https://core.telegram.org/api/stats)
 *     period in consideration
 */
final readonly class StatsGroupTopAdmin implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsGroupTopAdmin
{
    use ConstructorTrait;

    public const TL = 'statsGroupTopAdmin';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $deleted,
        public int $kicked,
        public int $banned,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            deleted: (int) ($data['deleted'] ?? 0),
            kicked: (int) ($data['kicked'] ?? 0),
            banned: (int) ($data['banned'] ?? 0),
        );
    }
}
