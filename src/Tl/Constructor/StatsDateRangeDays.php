<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel statistics date range
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsDateRangeDays.html
 *
 * @param int $min_date Initial date
 * @param int $max_date Final date
 */
final readonly class StatsDateRangeDays implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsDateRangeDays
{
    use ConstructorTrait;

    public const TL = 'statsDateRangeDays';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $min_date,
        public int $max_date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            min_date: (int) ($data['min_date'] ?? 0),
            max_date: (int) ($data['max_date'] ?? 0),
        );
    }
}
