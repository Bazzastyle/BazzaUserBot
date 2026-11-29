<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Messages with animated stickers can have a compressed svg (&lt; 300 bytes) to show the outline of
 *     the sticker before fetching the actual lottie animation.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photoPathSize.html
 *
 * @param string $type Always `j`
 * @param string $bytes Compressed SVG path payload, [see here for decompression
 *     instructions](https://core.telegram.org/api/files#vector-thumbnails)
 */
final readonly class PhotoPathSize implements \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize
{
    use ConstructorTrait;

    public const TL = 'photoPathSize';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $type,
        public string $bytes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            bytes: (string) ($data['bytes'] ?? ''),
        );
    }
}
