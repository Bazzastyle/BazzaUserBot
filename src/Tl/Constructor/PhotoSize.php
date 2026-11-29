<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Image description.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photoSize.html
 *
 * @param string $type [Thumbnail type
 *     »](https://core.telegram.org/api/files#image-thumbnail-types)
 * @param int $w Image width
 * @param int $h Image height
 * @param int $size File size
 */
final readonly class PhotoSize implements \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize
{
    use ConstructorTrait;

    public const TL = 'photoSize';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $type,
        public int $w,
        public int $h,
        public int $size,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
            size: (int) ($data['size'] ?? 0),
        );
    }
}
