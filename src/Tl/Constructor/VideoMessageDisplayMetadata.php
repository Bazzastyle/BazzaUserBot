<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageDisplayMetadata attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageDisplayMetadata.html
 *
 * @param list<Type\VideoMessageTrackEvent> $events
 */
final readonly class VideoMessageDisplayMetadata implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageDisplayMetadata
{
    use ConstructorTrait;

    public const TL = 'videoMessageDisplayMetadata';
    public const FLAG_TRUE = [];

    public function __construct(
        public array $events,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            events: Hydrator::list($data['events'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEvent::class),
        );
    }
}
