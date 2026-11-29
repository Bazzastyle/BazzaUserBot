<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Defines the width and height of an image uploaded as document
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/documentAttributeImageSize.html
 *
 * @param int $w Width of image
 * @param int $h Height of image
 */
final readonly class DocumentAttributeImageSize implements \Bazzastyle\BazzaUserBot\Tl\Type\DocumentAttribute
{
    use ConstructorTrait;

    public const TL = 'documentAttributeImageSize';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $w,
        public int $h,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
        );
    }
}
