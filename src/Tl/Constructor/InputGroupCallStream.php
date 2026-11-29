<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Chunk of a livestream
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputGroupCallStream.html
 *
 * @param Type\InputGroupCall $call Livestream info
 * @param int $time_ms Timestamp in milliseconds
 * @param int $scale Specifies the duration of the video segment to fetch in milliseconds, by
 *     bitshifting `1000` to the right `scale` times: `duration_ms := 1000 >> scale`
 * @param int|null $video_channel Selected video channel
 * @param int|null $video_quality Selected video quality (0 = lowest, 1 = medium, 2 = best)
 */
final readonly class InputGroupCallStream implements \Bazzastyle\BazzaUserBot\Tl\Type\InputFileLocation
{
    use ConstructorTrait;

    public const TL = 'inputGroupCallStream';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall $call,
        public int $time_ms,
        public int $scale,
        public ?int $video_channel = null,
        public ?int $video_quality = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            call: Hydrator::object($data['call'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputGroupCall::class),
            time_ms: (int) ($data['time_ms'] ?? 0),
            scale: (int) ($data['scale'] ?? 0),
            video_channel: isset($data['video_channel']) ? (int) $data['video_channel'] : null,
            video_quality: isset($data['video_quality']) ? (int) $data['video_quality'] : null,
        );
    }
}
