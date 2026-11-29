<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about an RTMP stream in a group call or livestream
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/groupCallStreamChannel.html
 *
 * @param int $channel Channel ID
 * @param int $scale Specifies the duration of the video segment to fetch in milliseconds, by
 *     bitshifting `1000` to the right `scale` times: `duration_ms := 1000 >> scale`.
 * @param int $last_timestamp_ms Last seen timestamp to easily start fetching livestream chunks
 *     using
 *     [inputGroupCallStream](https://docs.madelineproto.xyz/API_docs/constructors/inputGroupCallStream.html)
 */
final readonly class GroupCallStreamChannel implements \Bazzastyle\BazzaUserBot\Tl\Type\GroupCallStreamChannel
{
    use ConstructorTrait;

    public const TL = 'groupCallStreamChannel';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel,
        public int $scale,
        public int $last_timestamp_ms,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel: (int) ($data['channel'] ?? 0),
            scale: (int) ($data['scale'] ?? 0),
            last_timestamp_ms: (int) ($data['last_timestamp_ms'] ?? 0),
        );
    }
}
