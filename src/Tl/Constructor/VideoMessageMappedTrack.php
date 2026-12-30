<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageMappedTrack attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageMappedTrack.html
 *
 * @param Type\Rect $rect
 */
final readonly class VideoMessageMappedTrack implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageMappedTrack
{
    use ConstructorTrait;

    public const TL = 'videoMessageMappedTrack';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\Rect $rect,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            rect: Hydrator::object($data['rect'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Rect::class),
        );
    }
}
