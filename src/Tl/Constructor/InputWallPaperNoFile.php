<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Wallpaper with no file access hash, used for example when deleting (unsave=true) wallpapers using
 *     account.saveWallPaper, specifying just the wallpaper ID.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputWallPaperNoFile.html
 *
 * @param int $id Wallpaper ID
 */
final readonly class InputWallPaperNoFile implements \Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper
{
    use ConstructorTrait;

    public const TL = 'inputWallPaperNoFile';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
        );
    }
}
