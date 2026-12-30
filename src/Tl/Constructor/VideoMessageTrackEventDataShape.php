<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageTrackEventDataShape attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageTrackEventDataShape.html
 *
 * @param Type\VideoMessageShape $shape
 */
final readonly class VideoMessageTrackEventDataShape implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEventData
{
    use ConstructorTrait;

    public const TL = 'videoMessageTrackEventDataShape';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageShape $shape,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            shape: Hydrator::object($data['shape'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageShape::class),
        );
    }
}
