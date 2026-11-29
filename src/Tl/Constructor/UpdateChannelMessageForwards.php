<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The forward counter of a message in a channel has changed
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateChannelMessageForwards.html
 *
 * @param int $channel_id Channel ID
 * @param int $id ID of the message
 * @param int $forwards New forward counter
 */
final readonly class UpdateChannelMessageForwards implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateChannelMessageForwards';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public int $id,
        public int $forwards,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            id: (int) ($data['id'] ?? 0),
            forwards: (int) ($data['forwards'] ?? 0),
        );
    }
}
