<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageTrackEventDataPipCorner attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageTrackEventDataPipCorner.html
 *
 * @param bool $left
 * @param bool $bottom
 */
final readonly class VideoMessageTrackEventDataPipCorner implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEventData
{
    use ConstructorTrait;

    public const TL = 'videoMessageTrackEventDataPipCorner';
    public const FLAG_TRUE = ['left', 'bottom'];

    public function __construct(
        public bool $left = false,
        public bool $bottom = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            left: (bool) ($data['left'] ?? false),
            bottom: (bool) ($data['bottom'] ?? false),
        );
    }
}
