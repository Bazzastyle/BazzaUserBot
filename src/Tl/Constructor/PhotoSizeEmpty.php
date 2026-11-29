<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Empty constructor. Image with this thumbnail is unavailable.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photoSizeEmpty.html
 *
 * @param string $type [Thumbnail type
 *     »](https://core.telegram.org/api/files#image-thumbnail-types)
 */
final readonly class PhotoSizeEmpty implements \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize
{
    use ConstructorTrait;

    public const TL = 'photoSizeEmpty';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $type,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? ''),
        );
    }
}
