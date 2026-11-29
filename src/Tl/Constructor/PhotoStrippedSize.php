<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/photoStrippedSize.html
 *
 * @param string $type Thumbnail type
 * @param string $bytes Thumbnail data
 */
final readonly class PhotoStrippedSize implements \Bazzastyle\BazzaUserBot\Tl\Type\PhotoSize
{
    use ConstructorTrait;

    public const TL = 'photoStrippedSize';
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
