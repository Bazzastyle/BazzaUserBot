<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a channel post.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/mediaAreaChannelPost.html
 *
 * @param Type\MediaAreaCoordinates $coordinates The size and location of the media area
 *     corresponding to the location sticker on top of the
 *     story media.
 * @param int $channel_id The channel that posted the message
 * @param int $msg_id ID of the channel message
 */
final readonly class MediaAreaChannelPost implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea
{
    use ConstructorTrait;

    public const TL = 'mediaAreaChannelPost';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public int $channel_id,
        public int $msg_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            channel_id: (int) ($data['channel_id'] ?? 0),
            msg_id: (int) ($data['msg_id'] ?? 0),
        );
    }
}
