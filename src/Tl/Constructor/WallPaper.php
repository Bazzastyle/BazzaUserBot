<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a wallpaper based on an image.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallPaper.html
 *
 * @param int $id Identifier
 * @param int $access_hash Access hash
 * @param string $slug Unique wallpaper ID, used when generating [wallpaper
 *     links](https://core.telegram.org/api/links#wallpaper-links) or [importing
 *     wallpaper links](https://core.telegram.org/api/wallpapers).
 * @param Type\Document $document The actual wallpaper
 * @param bool $creator Whether we created this wallpaper
 * @param bool $default Whether this is the default wallpaper
 * @param bool $pattern Whether this is a [pattern wallpaper
 *     »](https://core.telegram.org/api/wallpapers#pattern-wallpapers)
 * @param bool $dark Whether this wallpaper should be used in dark mode.
 * @param Type\WallPaperSettings|null $settings Info on how to generate the wallpaper, according to
 *     [these instructions
 *     »](https://core.telegram.org/api/wallpapers).
 */
final readonly class WallPaper implements \Bazzastyle\BazzaUserBot\Tl\Type\WallPaper
{
    use ConstructorTrait;

    public const TL = 'wallPaper';
    public const FLAG_TRUE = ['creator', 'default', 'pattern', 'dark'];

    public function __construct(
        public int $id,
        public int $access_hash,
        public string $slug,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $document,
        public bool $creator = false,
        public bool $default = false,
        public bool $pattern = false,
        public bool $dark = false,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings $settings = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            access_hash: (int) ($data['access_hash'] ?? 0),
            slug: (string) ($data['slug'] ?? ''),
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            creator: (bool) ($data['creator'] ?? false),
            default: (bool) ($data['default'] ?? false),
            pattern: (bool) ($data['pattern'] ?? false),
            dark: (bool) ($data['dark'] ?? false),
            settings: isset($data['settings']) ? Hydrator::object($data['settings'], \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings::class) : null,
        );
    }
}
