<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An animated profile picture in MPEG4 format
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoSize.html
 *
 * @param string $type `u` for animated profile pictures, and `v` for trimmed and downscaled video
 *     previews
 * @param int $w Video width
 * @param int $h Video height
 * @param int $size File size
 * @param float|null $video_start_ts Timestamp that should be shown as static preview to the user
 *     (seconds)
 */
final readonly class VideoSize implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize
{
    use ConstructorTrait;

    public const TL = 'videoSize';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $type,
        public int $w,
        public int $h,
        public int $size,
        public ?float $video_start_ts = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
            size: (int) ($data['size'] ?? 0),
            video_start_ts: isset($data['video_start_ts']) ? (float) $data['video_start_ts'] : null,
        );
    }
}
