<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An animated profile picture based on a sticker.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoSizeStickerMarkup.html
 *
 * @param Type\InputStickerSet $stickerset Stickerset
 * @param int $sticker_id Sticker ID
 * @param list<int> $background_colors 1, 2, 3 or 4 RBG-24 colors used to generate a solid (1),
 *     gradient (2) or freeform gradient (3, 4) background, similar
 *     to how [fill
 *     wallpapers](https://core.telegram.org/api/wallpapers#fill-types)
 *     are generated. The rotation angle for gradient backgrounds is
 *     0.
 */
final readonly class VideoSizeStickerMarkup implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize
{
    use ConstructorTrait;

    public const TL = 'videoSizeStickerMarkup';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet $stickerset,
        public int $sticker_id,
        public array $background_colors,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stickerset: Hydrator::object($data['stickerset'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputStickerSet::class),
            sticker_id: (int) ($data['sticker_id'] ?? 0),
            background_colors: (array) Hydrator::deep($data['background_colors'] ?? []),
        );
    }
}
