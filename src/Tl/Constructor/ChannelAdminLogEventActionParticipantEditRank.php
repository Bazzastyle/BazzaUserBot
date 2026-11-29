<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * channelAdminLogEventActionParticipantEditRank attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/channelAdminLogEventActionParticipantEditRank.html
 *
 * @param int $user_id
 * @param string $prev_rank
 * @param string $new_rank
 */
final readonly class ChannelAdminLogEventActionParticipantEditRank implements \Bazzastyle\BazzaUserBot\Tl\Type\ChannelAdminLogEventAction
{
    use ConstructorTrait;

    public const TL = 'channelAdminLogEventActionParticipantEditRank';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $user_id,
        public string $prev_rank,
        public string $new_rank,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            user_id: (int) ($data['user_id'] ?? 0),
            prev_rank: (string) ($data['prev_rank'] ?? ''),
            new_rank: (string) ($data['new_rank'] ?? ''),
        );
    }
}
