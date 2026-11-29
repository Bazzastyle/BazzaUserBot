<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Description of an image and its content.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photoCachedSize.html
 *
 * @param string $type Thumbnail type
 * @param int $w Image width
 * @param int $h Image height
 * @param string $bytes Binary data, file content
 */
final readonly class PhotoCachedSize implements \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize
{
    use ConstructorTrait;

    public const TL = 'photoCachedSize';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $type,
        public int $w,
        public int $h,
        public string $bytes,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
            bytes: (string) ($data['bytes'] ?? ''),
        );
    }
}
