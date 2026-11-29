<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a channel post
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputMediaAreaChannelPost.html
 *
 * @param Type\MediaAreaCoordinates $coordinates The size and location of the media area
 *     corresponding to the location sticker on top of the
 *     story media.
 * @param Type\InputChannel $channel The channel that posted the message
 * @param int $msg_id ID of the channel message
 */
final readonly class InputMediaAreaChannelPost implements \Bazzastyle\BazzaUserBot\Tl\Type\MediaArea
{
    use ConstructorTrait;

    public const TL = 'inputMediaAreaChannelPost';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputChannel $channel,
        public int $msg_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            channel: Hydrator::object($data['channel'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputChannel::class),
            msg_id: (int) ($data['msg_id'] ?? 0),
        );
    }
}
