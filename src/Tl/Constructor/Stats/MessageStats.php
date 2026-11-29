<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stats;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Message statistics
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stats.messageStats.html
 *
 * @param Type\StatsGraph $views_graph Message view graph
 * @param Type\StatsGraph $reactions_by_emotion_graph A graph containing the number of reactions on
 *     stories categorized by emotion
 */
final readonly class MessageStats implements \Bazzastyle\BazzaUserBot\Tl\Type\Stats\MessageStats
{
    use ConstructorTrait;

    public const TL = 'stats.messageStats';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $views_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $reactions_by_emotion_graph,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            views_graph: Hydrator::object($data['views_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            reactions_by_emotion_graph: Hydrator::object($data['reactions_by_emotion_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
        );
    }
}
