<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel/supergroup (channel and/or channelFull) information was updated.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannel.html
 *
 * @param int $channel_id Channel ID
 */
final readonly class UpdateChannel implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannel';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
        );
    }
}
