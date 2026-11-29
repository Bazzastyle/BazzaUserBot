<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A stickerset was just moved to top, see here for more info »
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/updateMoveStickerSetToTop.html
 *
 * @param int $stickerset [Stickerset](https://core.telegram.org/api/stickers) ID
 * @param bool $masks This update is referring to a [mask
 *     stickerset](https://core.telegram.org/api/stickers#mask-stickers)
 * @param bool $emojis This update is referring to a [custom emoji
 *     stickerset](https://core.telegram.org/api/custom-emoji)
 */
final readonly class UpdateMoveStickerSetToTop implements \Bazzastyle\BazzaUserBot\Tl\Type\Update
{
    use ConstructorTrait;

    public const TL = 'updateMoveStickerSetToTop';
    public const FLAG_TRUE = ['masks', 'emojis'];

    public function __construct(
        public int $stickerset,
        public bool $masks = false,
        public bool $emojis = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stickerset: (int) ($data['stickerset'] ?? 0),
            masks: (bool) ($data['masks'] ?? false),
            emojis: (bool) ($data['emojis'] ?? false),
        );
    }
}
