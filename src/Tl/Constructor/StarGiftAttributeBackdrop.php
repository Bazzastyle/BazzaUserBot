<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The backdrop of a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeBackdrop.html
 *
 * @param string $name Name of the backdrop
 * @param int $backdrop_id Unique ID of the backdrop
 * @param int $center_color Color of the center of the backdrop in RGB24 format.
 * @param int $edge_color Color of the edges of the backdrop in RGB24 format.
 * @param int $pattern_color Color of the
 *     [starGiftAttributePattern](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributePattern.html)
 *     applied on the backdrop in RGB24 format.
 * @param int $text_color Color of the text on the backdrop in RGB24 format.
 * @param Type\StarGiftAttributeRarity $rarity
 */
final readonly class StarGiftAttributeBackdrop implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributeBackdrop';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $name,
        public int $backdrop_id,
        public int $center_color,
        public int $edge_color,
        public int $pattern_color,
        public int $text_color,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeRarity $rarity,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            backdrop_id: (int) ($data['backdrop_id'] ?? 0),
            center_color: (int) ($data['center_color'] ?? 0),
            edge_color: (int) ($data['edge_color'] ?? 0),
            pattern_color: (int) ($data['pattern_color'] ?? 0),
            text_color: (int) ($data['text_color'] ?? 0),
            rarity: Hydrator::object($data['rarity'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeRarity::class),
        );
    }
}
