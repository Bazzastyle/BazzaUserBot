<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Video
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/pageBlockVideo.html
 *
 * @param int $video_id Video ID
 * @param Type\PageCaption $caption Caption
 * @param bool $autoplay Whether the video is set to autoplay
 * @param bool $loop Whether the video is set to loop
 * @param bool $spoiler
 */
final readonly class PageBlockVideo implements \Bazzastyle\BazzaUserBot\Tl\Type\PageBlock
{
    use ConstructorTrait;

    public const TL = 'pageBlockVideo';
    public const FLAG_TRUE = ['autoplay', 'loop', 'spoiler'];

    public function __construct(
        public int $video_id,
        public \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption $caption,
        public bool $autoplay = false,
        public bool $loop = false,
        public bool $spoiler = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            video_id: (int) ($data['video_id'] ?? 0),
            caption: Hydrator::object($data['caption'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\PageCaption::class),
            autoplay: (bool) ($data['autoplay'] ?? false),
            loop: (bool) ($data['loop'] ?? false),
            spoiler: (bool) ($data['spoiler'] ?? false),
        );
    }
}
