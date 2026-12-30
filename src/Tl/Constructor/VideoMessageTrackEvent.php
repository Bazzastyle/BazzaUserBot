<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageTrackEvent attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageTrackEvent.html
 *
 * @param int $pts
 * @param Type\VideoMessageTrackEventData $data
 * @param bool $instant
 */
final readonly class VideoMessageTrackEvent implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEvent
{
    use ConstructorTrait;

    public const TL = 'videoMessageTrackEvent';
    public const FLAG_TRUE = ['instant'];

    public function __construct(
        public int $pts,
        public \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEventData $data,
        public bool $instant = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            pts: (int) ($data['pts'] ?? 0),
            data: Hydrator::object($data['data'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEventData::class),
            instant: (bool) ($data['instant'] ?? false),
        );
    }
}
