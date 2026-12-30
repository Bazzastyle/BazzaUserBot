<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageTrackEventDataTrackMap attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageTrackEventDataTrackMap.html
 *
 * @param Type\VideoMessageMappedTrack $primary
 * @param Type\VideoMessageMappedTrack|null $secondary
 */
final readonly class VideoMessageTrackEventDataTrackMap implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEventData
{
    use ConstructorTrait;

    public const TL = 'videoMessageTrackEventDataTrackMap';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageMappedTrack $primary,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageMappedTrack $secondary = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            primary: Hydrator::object($data['primary'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageMappedTrack::class),
            secondary: isset($data['secondary']) ? Hydrator::object($data['secondary'], \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageMappedTrack::class) : null,
        );
    }
}
