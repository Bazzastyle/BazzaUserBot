<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * An animated profile picture based on a custom emoji sticker.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/videoSizeEmojiMarkup.html
 *
 * @param int $emoji_id [Custom emoji ID](https://core.telegram.org/api/custom-emoji): the custom
 *     emoji sticker is shown at the center of the profile picture and occupies at
 *     most 67% of it.
 * @param list<int> $background_colors 1, 2, 3 or 4 RBG-24 colors used to generate a solid (1),
 *     gradient (2) or freeform gradient (3, 4) background, similar
 *     to how [fill
 *     wallpapers](https://core.telegram.org/api/wallpapers#fill-types)
 *     are generated. The rotation angle for gradient backgrounds is
 *     0.
 */
final readonly class VideoSizeEmojiMarkup implements \Bazzastyle\BazzaUserBot\Tl\Type\VideoSize
{
    use ConstructorTrait;

    public const TL = 'videoSizeEmojiMarkup';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $emoji_id,
        public array $background_colors,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            emoji_id: (int) ($data['emoji_id'] ?? 0),
            background_colors: (array) Hydrator::deep($data['background_colors'] ?? []),
        );
    }
}
