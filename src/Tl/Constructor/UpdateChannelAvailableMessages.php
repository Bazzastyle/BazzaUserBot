<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The history of a channel/supergroup was hidden.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelAvailableMessages.html
 *
 * @param int $channel_id Channel/supergroup ID
 * @param int $available_min_id Identifier of a maximum unavailable message in a channel due to
 *     hidden history.
 */
final readonly class UpdateChannelAvailableMessages implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelAvailableMessages';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public int $available_min_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            available_min_id: (int) ($data['available_min_id'] ?? 0),
        );
    }
}
