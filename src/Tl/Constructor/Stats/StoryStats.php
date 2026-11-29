<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stats;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains statistics about a story.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stats.storyStats.html
 *
 * @param Type\StatsGraph $views_graph A graph containing the number of story views and shares
 * @param Type\StatsGraph $reactions_by_emotion_graph A bar graph containing the number of story
 *     reactions categorized by "emotion" (i.e.
 *     Positive, Negative, Other, etc...)
 */
final readonly class StoryStats implements \Bazzastyle\BazzaUserBot\Tl\Type\Stats\StoryStats
{
    use ConstructorTrait;

    public const TL = 'stats.storyStats';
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
