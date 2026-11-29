<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Inline image
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/textImage.html
 *
 * @param int $document_id Document ID
 * @param int $w Width
 * @param int $h Height
 */
final readonly class TextImage implements \Bazzastyle\BazzaUserBot\Tl\Type\RichText
{
    use ConstructorTrait;

    public const TL = 'textImage';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $document_id,
        public int $w,
        public int $h,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            document_id: (int) ($data['document_id'] ?? 0),
            w: (int) ($data['w'] ?? 0),
            h: (int) ($data['h'] ?? 0),
        );
    }
}
