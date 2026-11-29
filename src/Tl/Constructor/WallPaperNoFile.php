<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a wallpaper only based on colors/gradients.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallPaperNoFile.html
 *
 * @param int $id Wallpaper ID
 * @param bool $default Whether this is the default wallpaper
 * @param bool $dark Whether this wallpaper should be used in dark mode.
 * @param Type\WallPaperSettings|null $settings Info on how to generate the wallpaper.
 */
final readonly class WallPaperNoFile implements \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper
{
    use ConstructorTrait;

    public const TL = 'wallPaperNoFile';
    public const FLAG_TRUE = ['default', 'dark'];

    public function __construct(
        public int $id,
        public bool $default = false,
        public bool $dark = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings $settings = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            default: (bool) ($data['default'] ?? false),
            dark: (bool) ($data['dark'] ?? false),
            settings: isset($data['settings']) ? Hydrator::object($data['settings'], \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings::class) : null,
        );
    }
}
