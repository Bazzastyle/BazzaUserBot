<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents a message effect ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/availableEffect.html
 *
 * @param int $id Unique effect ID.
 * @param string $emoticon Emoji corresponding to the effect, to be used as icon for the effect if
 *     `static_icon_id` is not set.
 * @param int $effect_sticker_id Contains the preview [animation (TGS format
 *     »)](https://core.telegram.org/api/stickers#animated-stickers),
 *     used for the effect selection menu.
 * @param bool $premium_required Whether a [Premium](https://core.telegram.org/api/premium)
 *     subscription is required to use this effect.
 * @param int|null $static_icon_id ID of the document containing the static icon (WEBP) of the
 *     effect.
 * @param int|null $effect_animation_id If set, contains the actual animated effect [(TGS format
 *     »)](https://core.telegram.org/api/stickers#animated-stickers).
 *     If not set, the animated effect must be set equal to the
 *     [premium animated sticker
 *     effect](https://core.telegram.org/api/stickers#premium-animated-sticker-effects)
 *     associated to the animated sticker specified in
 *     `effect_sticker_id` (always different from the preview
 *     animation, fetched thanks to the
 *     [videoSize](https://docs.madelineproto.xyz/API_docs/constructors/videoSize.html)
 *     of type `f` as specified [here
 *     »](https://core.telegram.org/api/stickers#premium-animated-sticker-effects)).
 */
final readonly class AvailableEffect implements \Bazzastyle\BazzaUserBot\Tl\Type\AvailableEffect
{
    use ConstructorTrait;

    public const TL = 'availableEffect';
    public const FLAG_TRUE = ['premium_required'];

    public function __construct(
        public int $id,
        public string $emoticon,
        public int $effect_sticker_id,
        public bool $premium_required = false,
        public ?int $static_icon_id = null,
        public ?int $effect_animation_id = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            emoticon: (string) ($data['emoticon'] ?? ''),
            effect_sticker_id: (int) ($data['effect_sticker_id'] ?? 0),
            premium_required: (bool) ($data['premium_required'] ?? false),
            static_icon_id: isset($data['static_icon_id']) ? (int) $data['static_icon_id'] : null,
            effect_animation_id: isset($data['effect_animation_id']) ? (int) $data['effect_animation_id'] : null,
        );
    }
}
