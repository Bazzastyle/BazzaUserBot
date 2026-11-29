<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Wallpaper rendering information.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallPaperSettings.html
 *
 * @param bool $blur For [image wallpapers
 *     »](https://core.telegram.org/api/wallpapers#image-wallpapers): if set, the
 *     JPEG must be downscaled to fit in 450x450 square and then box-blurred with
 *     radius 12.
 * @param bool $motion If set, the background needs to be slightly moved when the device is rotated.
 * @param int|null $background_color Used for [solid
 *     »](https://core.telegram.org/api/wallpapers#solid-fill),
 *     [gradient
 *     »](https://core.telegram.org/api/wallpapers#gradient-fill) and
 *     [freeform gradient
 *     »](https://core.telegram.org/api/wallpapers#freeform-gradient-fill)
 *     fills.
 * @param int|null $second_background_color Used for [gradient
 *     »](https://core.telegram.org/api/wallpapers#gradient-fill)
 *     and [freeform gradient
 *     »](https://core.telegram.org/api/wallpapers#freeform-gradient-fill)
 *     fills.
 * @param int|null $third_background_color Used for [freeform gradient
 *     »](https://core.telegram.org/api/wallpapers#freeform-gradient-fill)
 *     fills.
 * @param int|null $fourth_background_color Used for [freeform gradient
 *     »](https://core.telegram.org/api/wallpapers#freeform-gradient-fill)
 *     fills.
 * @param int|null $intensity Used for [pattern wallpapers
 *     »](https://core.telegram.org/api/wallpapers#pattern-wallpapers).
 * @param int|null $rotation Clockwise rotation angle of the gradient, in degrees; 0-359. Should be
 *     always divisible by 45.
 * @param string|null $emoticon If set, this wallpaper can be used as a channel wallpaper and is
 *     represented by the specified UTF-8 emoji.
 */
final readonly class WallPaperSettings implements \Bazzastyle\BazzaUserBot\Tl\Type\WallPaperSettings
{
    use ConstructorTrait;

    public const TL = 'wallPaperSettings';
    public const FLAG_TRUE = ['blur', 'motion'];

    public function __construct(
        public bool $blur = false,
        public bool $motion = false,
        public ?int $background_color = null,
        public ?int $second_background_color = null,
        public ?int $third_background_color = null,
        public ?int $fourth_background_color = null,
        public ?int $intensity = null,
        public ?int $rotation = null,
        public ?string $emoticon = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            blur: (bool) ($data['blur'] ?? false),
            motion: (bool) ($data['motion'] ?? false),
            background_color: isset($data['background_color']) ? (int) $data['background_color'] : null,
            second_background_color: isset($data['second_background_color']) ? (int) $data['second_background_color'] : null,
            third_background_color: isset($data['third_background_color']) ? (int) $data['third_background_color'] : null,
            fourth_background_color: isset($data['fourth_background_color']) ? (int) $data['fourth_background_color'] : null,
            intensity: isset($data['intensity']) ? (int) $data['intensity'] : null,
            rotation: isset($data['rotation']) ? (int) $data['rotation'] : null,
            emoticon: isset($data['emoticon']) ? (string) $data['emoticon'] : null,
        );
    }
}
