<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel statistics percentage.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsPercentValue.html
 *
 * @param float $part Partial value
 * @param float $total Total value
 */
final readonly class StatsPercentValue implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsPercentValue
{
    use ConstructorTrait;

    public const TL = 'statsPercentValue';
    public const FLAG_TRUE = [];

    public function __construct(
        public float $part,
        public float $total,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            part: (float) ($data['part'] ?? 0),
            total: (float) ($data['total'] ?? 0),
        );
    }
}
