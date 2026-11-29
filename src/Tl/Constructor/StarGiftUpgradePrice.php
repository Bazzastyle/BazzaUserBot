<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * starGiftUpgradePrice attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starGiftUpgradePrice.html
 *
 * @param int $date
 * @param int $upgrade_stars
 */
final readonly class StarGiftUpgradePrice implements \Bazzastyle\BazzaUserBot\Tl\Type\StarGiftUpgradePrice
{
    use ConstructorTrait;

    public const TL = 'starGiftUpgradePrice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $date,
        public int $upgrade_stars,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            date: (int) ($data['date'] ?? 0),
            upgrade_stars: (int) ($data['upgrade_stars'] ?? 0),
        );
    }
}
