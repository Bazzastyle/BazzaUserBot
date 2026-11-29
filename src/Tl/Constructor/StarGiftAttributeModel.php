<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * The model of a collectible gift ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeModel.html
 *
 * @param string $name Name of the model
 * @param Type\Document $document The [sticker](https://core.telegram.org/api/stickers) representing
 *     the upgraded gift
 * @param Type\StarGiftAttributeRarity $rarity
 * @param bool $crafted
 */
final readonly class StarGiftAttributeModel implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributeModel';
    public const FLAG_TRUE = ['crafted'];

    public function __construct(
        public string $name,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $document,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeRarity $rarity,
        public bool $crafted = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            rarity: Hydrator::object($data['rarity'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeRarity::class),
            crafted: (bool) ($data['crafted'] ?? false),
        );
    }
}
