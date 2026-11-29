<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A sticker applied on the backdrop of a collectible gift » using a repeating pattern.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributePattern.html
 *
 * @param string $name Name of the symbol
 * @param Type\Document $document The symbol
 * @param Type\StarGiftAttributeRarity $rarity
 */
final readonly class StarGiftAttributePattern implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttribute
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributePattern';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $name,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Document $document,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeRarity $rarity,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            document: Hydrator::object($data['document'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Document::class),
            rarity: Hydrator::object($data['rarity'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeRarity::class),
        );
    }
}
