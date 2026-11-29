<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Represents the profile's star rating, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsRating.html
 *
 * @param int $level The current level, may be negative.
 * @param int $current_level_stars The numerical value of the rating required for the current level.
 * @param int $stars Numerical value of the current rating.
 * @param int|null $next_level_stars The numerical value of the rating required for the next level.
 */
final readonly class StarsRating implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsRating
{
    use ConstructorTrait;

    public const TL = 'starsRating';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $level,
        public int $current_level_stars,
        public int $stars,
        public ?int $next_level_stars = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            level: (int) ($data['level'] ?? 0),
            current_level_stars: (int) ($data['current_level_stars'] ?? 0),
            stars: (int) ($data['stars'] ?? 0),
            next_level_stars: isset($data['next_level_stars']) ? (int) $data['next_level_stars'] : null,
        );
    }
}
