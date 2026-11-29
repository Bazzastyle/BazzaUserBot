<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Progressively encoded photosize
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photoSizeProgressive.html
 *
 * @param string $type [Photosize type
 *     »](https://core.telegram.org/api/files#image-thumbnail-types)
 * @param int $w Photo width
 * @param int $h Photo height
 * @param list<int> $sizes Sizes of progressive JPEG file prefixes, which can be used to
 *     preliminarily show the image.
 */
final readonly class PhotoSizeProgressive implements \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize
{
    use ConstructorTrait;

    public const TL = 'photoSizeProgressive';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $type,
        public int $w,
        public int $h,
        public array $sizes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
            sizes: (array) Hydrator::deep($data['sizes'] ?? []),
        );
    }
}
