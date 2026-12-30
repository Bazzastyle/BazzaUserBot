<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * videoMessageTrackEventDataLayout attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoMessageTrackEventDataLayout.html
 *
 * @param bool $swapped
 * @param bool $pip
 */
final readonly class VideoMessageTrackEventDataLayout implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoMessageTrackEventData
{
    use ConstructorTrait;

    public const TL = 'videoMessageTrackEventDataLayout';
    public const FLAG_TRUE = ['swapped', 'pip'];

    public function __construct(
        public bool $swapped = false,
        public bool $pip = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            swapped: (bool) ($data['swapped'] ?? false),
            pip: (bool) ($data['pip'] ?? false),
        );
    }
}
