<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftAttributeRarity attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeRarity.html
 *
 * @param int $permille
 */
final readonly class StarGiftAttributeRarity implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftAttributeRarity
{
    use ConstructorTrait;

    public const TL = 'starGiftAttributeRarity';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $permille,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            permille: (int) ($data['permille'] ?? 0),
        );
    }
}
