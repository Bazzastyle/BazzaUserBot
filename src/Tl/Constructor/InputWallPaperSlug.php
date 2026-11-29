<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Wallpaper by slug (a unique ID, obtained from a wallpaper link »)
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputWallPaperSlug.html
 *
 * @param string $slug Unique wallpaper ID
 */
final readonly class InputWallPaperSlug implements \Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper
{
    use ConstructorTrait;

    public const TL = 'inputWallPaperSlug';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $slug,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            slug: (string) ($data['slug'] ?? ''),
        );
    }
}
