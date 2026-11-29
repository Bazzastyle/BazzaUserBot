<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stats;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Channel statistics.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stats.broadcastStats.html
 *
 * @param Type\StatsDateRangeDays $period Period in consideration
 * @param Type\StatsAbsValueAndPrev $followers Follower count change for period in consideration
 * @param Type\StatsAbsValueAndPrev $views_per_post `total_viewcount/postcount`, for posts posted
 *     during the period in consideration. Note that in
 *     this case, `current` refers to the `period` in
 *     consideration (`min_date` till `max_date`), and
 *     `prev` refers to the previous period (`(min_date
 *     - (max_date - min_date))` till `min_date`).
 * @param Type\StatsAbsValueAndPrev $shares_per_post `total_sharecount/postcount`, for posts posted
 *     during the period in consideration. Note that
 *     in this case, `current` refers to the `period`
 *     in consideration (`min_date` till `max_date`),
 *     and `prev` refers to the previous period
 *     (`(min_date - (max_date - min_date))` till
 *     `min_date`)
 * @param Type\StatsAbsValueAndPrev $reactions_per_post `total_reactions/postcount`, for posts
 *     posted during the period in consideration.
 *     Note that in this case, `current` refers to
 *     the `period` in consideration (`min_date`
 *     till `max_date`), and `prev` refers to the
 *     previous period (`(min_date - (max_date -
 *     min_date))` till `min_date`)
 * @param Type\StatsAbsValueAndPrev $views_per_story `total_views/storycount`, for posts posted
 *     during the period in consideration. Note that
 *     in this case, `current` refers to the `period`
 *     in consideration (`min_date` till `max_date`),
 *     and `prev` refers to the previous period
 *     (`(min_date - (max_date - min_date))` till
 *     `min_date`)
 * @param Type\StatsAbsValueAndPrev $shares_per_story `total_shares/storycount`, for posts posted
 *     during the period in consideration. Note that
 *     in this case, `current` refers to the `period`
 *     in consideration (`min_date` till `max_date`),
 *     and `prev` refers to the previous period
 *     (`(min_date - (max_date - min_date))` till
 *     `min_date`)
 * @param Type\StatsAbsValueAndPrev $reactions_per_story `total_reactions/storycount`, for posts
 *     posted during the period in consideration.
 *     Note that in this case, `current` refers to
 *     the `period` in consideration (`min_date`
 *     till `max_date`), and `prev` refers to the
 *     previous period (`(min_date - (max_date -
 *     min_date))` till `min_date`)
 * @param Type\StatsPercentValue $enabled_notifications Percentage of subscribers with enabled
 *     notifications
 * @param Type\StatsGraph $growth_graph Channel growth graph (absolute subscriber count)
 * @param Type\StatsGraph $followers_graph Followers growth graph (relative subscriber count)
 * @param Type\StatsGraph $mute_graph Muted users graph (relative)
 * @param Type\StatsGraph $top_hours_graph Views per hour graph (absolute)
 * @param Type\StatsGraph $interactions_graph Interactions graph (absolute)
 * @param Type\StatsGraph $iv_interactions_graph IV interactions graph (absolute)
 * @param Type\StatsGraph $views_by_source_graph Views by source graph (absolute)
 * @param Type\StatsGraph $new_followers_by_source_graph New followers by source graph (absolute)
 * @param Type\StatsGraph $languages_graph Subscriber language graph (pie chart)
 * @param Type\StatsGraph $reactions_by_emotion_graph A graph containing the number of reactions on
 *     posts categorized by emotion
 * @param Type\StatsGraph $story_interactions_graph A graph containing the number of story views and
 *     shares
 * @param Type\StatsGraph $story_reactions_by_emotion_graph A graph containing the number of
 *     reactions on stories categorized by
 *     emotion
 * @param list<Type\PostInteractionCounters> $recent_posts_interactions Detailed statistics about
 *     number of views and shares
 *     of recently sent messages
 *     and stories
 */
final readonly class BroadcastStats implements \Bazzastyle\BazzaUserBot\Tl\Type\Stats\BroadcastStats
{
    use ConstructorTrait;

    public const TL = 'stats.broadcastStats';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsDateRangeDays $period,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $followers,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $views_per_post,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $shares_per_post,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $reactions_per_post,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $views_per_story,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $shares_per_story,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $reactions_per_story,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsPercentValue $enabled_notifications,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $growth_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $followers_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $mute_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $top_hours_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $interactions_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $iv_interactions_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $views_by_source_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $new_followers_by_source_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $languages_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $reactions_by_emotion_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $story_interactions_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $story_reactions_by_emotion_graph,
        public array $recent_posts_interactions,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            period: Hydrator::object($data['period'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsDateRangeDays::class),
            followers: Hydrator::object($data['followers'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            views_per_post: Hydrator::object($data['views_per_post'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            shares_per_post: Hydrator::object($data['shares_per_post'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            reactions_per_post: Hydrator::object($data['reactions_per_post'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            views_per_story: Hydrator::object($data['views_per_story'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            shares_per_story: Hydrator::object($data['shares_per_story'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            reactions_per_story: Hydrator::object($data['reactions_per_story'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            enabled_notifications: Hydrator::object($data['enabled_notifications'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsPercentValue::class),
            growth_graph: Hydrator::object($data['growth_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            followers_graph: Hydrator::object($data['followers_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            mute_graph: Hydrator::object($data['mute_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            top_hours_graph: Hydrator::object($data['top_hours_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            interactions_graph: Hydrator::object($data['interactions_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            iv_interactions_graph: Hydrator::object($data['iv_interactions_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            views_by_source_graph: Hydrator::object($data['views_by_source_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            new_followers_by_source_graph: Hydrator::object($data['new_followers_by_source_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            languages_graph: Hydrator::object($data['languages_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            reactions_by_emotion_graph: Hydrator::object($data['reactions_by_emotion_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            story_interactions_graph: Hydrator::object($data['story_interactions_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            story_reactions_by_emotion_graph: Hydrator::object($data['story_reactions_by_emotion_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            recent_posts_interactions: Hydrator::list($data['recent_posts_interactions'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\PostInteractionCounters::class),
        );
    }
}
