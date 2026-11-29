<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * peerColorCollectible attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/peerColorCollectible.html
 *
 * @param int $collectible_id
 * @param int $gift_emoji_id
 * @param int $background_emoji_id
 * @param int $accent_color
 * @param list<int> $colors
 * @param int|null $dark_accent_color
 * @param list<int>|null $dark_colors
 */
final readonly class PeerColorCollectible implements \Bazzastyle\BazzaUserBot\Tl\Type\PeerColor
{
    use ConstructorTrait;

    public const TL = 'peerColorCollectible';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $collectible_id,
        public int $gift_emoji_id,
        public int $background_emoji_id,
        public int $accent_color,
        public array $colors,
        public ?int $dark_accent_color = null,
        public ?array $dark_colors = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            collectible_id: (int) ($data['collectible_id'] ?? 0),
            gift_emoji_id: (int) ($data['gift_emoji_id'] ?? 0),
            background_emoji_id: (int) ($data['background_emoji_id'] ?? 0),
            accent_color: (int) ($data['accent_color'] ?? 0),
            colors: (array) Hydrator::deep($data['colors'] ?? []),
            dark_accent_color: isset($data['dark_accent_color']) ? (int) $data['dark_accent_color'] : null,
            dark_colors: isset($data['dark_colors']) ? Hydrator::deep($data['dark_colors']) : null,
        );
    }
}
