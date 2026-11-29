<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Information about an active supergroup inviter
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsGroupTopInviter.html
 *
 * @param int $user_id User ID
 * @param int $invitations Number of invitations for
 *     [statistics](https://core.telegram.org/api/stats) period in consideration
 */
final readonly class StatsGroupTopInviter implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsGroupTopInviter
{
    use ConstructorTrait;

    public const TL = 'statsGroupTopInviter';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public int $invitations,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            invitations: (int) ($data['invitations'] ?? 0),
        );
    }
}
