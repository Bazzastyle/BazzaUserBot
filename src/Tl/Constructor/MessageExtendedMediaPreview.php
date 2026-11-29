<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Paid media preview for not yet purchased paid media, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/messageExtendedMediaPreview.html
 *
 * @param int|null $w Width
 * @param int|null $h Height
 * @param Type\PhotoSize|null $thumb [Extremely low resolution
 *     thumbnail](https://core.telegram.org/api/files#stripped-thumbnails).
 * @param int|null $video_duration Video duration for videos.
 */
final readonly class MessageExtendedMediaPreview implements \Bazzastyle\BazzaUserBot\Tl\Type\MessageExtendedMedia
{
    use ConstructorTrait;

    public const TL = 'messageExtendedMediaPreview';
    public const FLAG_TRUE = [];

    public function __construct(
        public ?int $w = null,
        public ?int $h = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize $thumb = null,
        public ?int $video_duration = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            w: isset($data['w']) ? (int) $data['w'] : null,
            h: isset($data['h']) ? (int) $data['h'] : null,
            thumb: isset($data['thumb']) ? Hydrator::object($data['thumb'], \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize::class) : null,
            video_duration: isset($data['video_duration']) ? (int) $data['video_duration'] : null,
        );
    }
}
