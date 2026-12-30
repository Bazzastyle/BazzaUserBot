<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageTrackEventDataPipMove attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageTrackEventDataPipMove.html
 *
 * @param int $x
 * @param int $y
 */
final readonly class VideoMessageTrackEventDataPipMove implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEventData
{
    use ConstructorTrait;

    public const TL = 'videoMessageTrackEventDataPipMove';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $x,
        public int $y,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            x: (int) ($data['x'] ?? 0),
            y: (int) ($data['y'] ?? 0),
        );
    }
}
