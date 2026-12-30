<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines a video
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeVideo.html
 *
 * @param float $duration Duration in seconds
 * @param int $w Video width
 * @param int $h Video height
 * @param bool $round_message Whether this is a round video
 * @param bool $supports_streaming Whether the video supports streaming
 * @param bool $nosound Whether the specified document is a video file with no audio tracks
 * @param int|null $preload_prefix_size Number of bytes to preload when preloading videos
 *     (particularly [video
 *     stories](https://core.telegram.org/api/stories)).
 * @param float|null $video_start_ts Floating point UNIX timestamp in seconds, indicating the frame
 *     of the video that should be used as static preview and
 *     thumbnail.
 * @param string|null $video_codec Codec used for the video, i.e. "h264", "h265", or "av1"
 * @param Type\VideoMessageDisplayMetadata|null $display_metadata
 */
final readonly class DocumentAttributeVideo implements \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute
{
    use ConstructorTrait;

    public const TL = 'documentAttributeVideo';
    public const FLAG_TRUE = ['round_message', 'supports_streaming', 'nosound'];

    public function __construct(
        public float $duration,
        public int $w,
        public int $h,
        public bool $round_message = false,
        public bool $supports_streaming = false,
        public bool $nosound = false,
        public ?int $preload_prefix_size = null,
        public ?float $video_start_ts = null,
        public ?string $video_codec = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageDisplayMetadata $display_metadata = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            duration: (float) ($data['duration'] ?? 0),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
            round_message: (bool) ($data['round_message'] ?? false),
            supports_streaming: (bool) ($data['supports_streaming'] ?? false),
            nosound: (bool) ($data['nosound'] ?? false),
            preload_prefix_size: isset($data['preload_prefix_size']) ? (int) $data['preload_prefix_size'] : null,
            video_start_ts: isset($data['video_start_ts']) ? (float) $data['video_start_ts'] : null,
            video_codec: isset($data['video_codec']) ? (string) $data['video_codec'] : null,
            display_metadata: isset($data['display_metadata']) ? Hydrator::object($data['display_metadata'], \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageDisplayMetadata::class) : null,
        );
    }
}
