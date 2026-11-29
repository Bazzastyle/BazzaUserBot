<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Statistics value couple; initial and final value for period of time currently in consideration
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/statsAbsValueAndPrev.html
 *
 * @param float $current Current value
 * @param float $previous Previous value
 */
final readonly class StatsAbsValueAndPrev implements \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev
{
    use ConstructorTrait;

    public const TL = 'statsAbsValueAndPrev';
    public const FLAG_TRUE = [];

    public function __construct(
        public float $current,
        public float $previous,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            current: (float) ($data['current'] ?? 0),
            previous: (float) ($data['previous'] ?? 0),
        );
    }
}
