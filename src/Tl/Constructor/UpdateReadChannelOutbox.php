<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Outgoing messages in a channel/supergroup were read
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateReadChannelOutbox.html
 *
 * @param int $channel_id Channel/supergroup ID
 * @param int $max_id Position up to which all outgoing messages are read.
 */
final readonly class UpdateReadChannelOutbox implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateReadChannelOutbox';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public int $max_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            max_id: (int) ($data['max_id'] ?? 0),
        );
    }
}
