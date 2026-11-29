<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Theme settings
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputThemeSettings.html
 *
 * @param Type\BaseTheme $base_theme Default theme on which this theme is based
 * @param int $accent_color Accent color, ARGB format
 * @param bool $message_colors_animated If set, the freeform gradient fill needs to be animated on
 *     every sent message
 * @param int|null $outbox_accent_color Accent color of outgoing messages in ARGB format
 * @param list<int>|null $message_colors The fill to be used as a background for outgoing messages,
 *     in RGB24 format. If just one or two equal colors are
 *     provided, describes a solid fill of a background. If two
 *     different colors are provided, describes the top and bottom
 *     colors of a 0-degree gradient. If three or four colors are
 *     provided, describes a freeform gradient fill of a
 *     background.
 * @param Type\InputWallPaper|null $wallpaper [inputWallPaper](https://docs.madelineproto.xyz/API_docs/constructors/inputWallPaper.html)
 *     or
 *     [inputWallPaperSlug](https://docs.madelineproto.xyz/API_docs/constructors/inputWallPaper.html)
 *     when passing wallpaper files for
 *     [image](https://core.telegram.org/api/wallpapers#image-wallpapers)
 *     or
 *     [pattern](https://core.telegram.org/api/wallpapers#pattern-wallpapers)
 *     wallpapers,
 *     [inputWallPaperNoFile](https://docs.madelineproto.xyz/API_docs/constructors/inputWallPaperNoFile.html)
 *     with `id=0` otherwise.
 * @param Type\WallPaperSettings|null $wallpaper_settings [Wallpaper](https://core.telegram.org/api/wallpapers)
 *     settings.
 */
final readonly class InputThemeSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\InputThemeSettings
{
    use ConstructorTrait;

    public const TL = 'inputThemeSettings';
    public const FLAG_TRUE = ['message_colors_animated'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\BaseTheme $base_theme,
        public int $accent_color,
        public bool $message_colors_animated = false,
        public ?int $outbox_accent_color = null,
        public ?array $message_colors = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper $wallpaper = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings $wallpaper_settings = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            base_theme: Hydrator::object($data['base_theme'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\BaseTheme::class),
            accent_color: (int) ($data['accent_color'] ?? 0),
            message_colors_animated: (bool) ($data['message_colors_animated'] ?? false),
            outbox_accent_color: isset($data['outbox_accent_color']) ? (int) $data['outbox_accent_color'] : null,
            message_colors: isset($data['message_colors']) ? Hydrator::deep($data['message_colors']) : null,
            wallpaper: isset($data['wallpaper']) ? Hydrator::object($data['wallpaper'], \Bazzastyle\BazzaUserBot\Tl\Type\InputWallPaper::class) : null,
            wallpaper_settings: isset($data['wallpaper_settings']) ? Hydrator::object($data['wallpaper_settings'], \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings::class) : null,
        );
    }
}
