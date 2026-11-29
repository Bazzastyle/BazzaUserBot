<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stats;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * stats.pollStats attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stats.pollStats.html
 *
 * @param Type\StatsGraph $votes_graph
 */
final readonly class PollStats implements \Bazzastyle\BazzaUserBot\Tl\Type\Stats\PollStats
{
    use ConstructorTrait;

    public const TL = 'stats.pollStats';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $votes_graph,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            votes_graph: Hydrator::object($data['votes_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
        );
    }
}
