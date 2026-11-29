<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Stats;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Supergroup statistics
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/stats.megagroupStats.html
 *
 * @param Type\StatsDateRangeDays $period Period in consideration
 * @param Type\StatsAbsValueAndPrev $members Member count change for period in consideration
 * @param Type\StatsAbsValueAndPrev $messages Message number change for period in consideration
 * @param Type\StatsAbsValueAndPrev $viewers Number of users that viewed messages, for range in
 *     consideration
 * @param Type\StatsAbsValueAndPrev $posters Number of users that posted messages, for range in
 *     consideration
 * @param Type\StatsGraph $growth_graph Supergroup growth graph (absolute subscriber count)
 * @param Type\StatsGraph $members_graph Members growth (relative subscriber count)
 * @param Type\StatsGraph $new_members_by_source_graph New members by source graph
 * @param Type\StatsGraph $languages_graph Subscriber language graph (pie chart)
 * @param Type\StatsGraph $messages_graph Message activity graph (stacked bar graph, message type)
 * @param Type\StatsGraph $actions_graph Group activity graph (deleted, modified messages, blocked
 *     users)
 * @param Type\StatsGraph $top_hours_graph Activity per hour graph (absolute)
 * @param Type\StatsGraph $weekdays_graph Activity per day of week graph (absolute)
 * @param list<Type\StatsGroupTopPoster> $top_posters Info about most active group members
 * @param list<Type\StatsGroupTopAdmin> $top_admins Info about most active group admins
 * @param list<Type\StatsGroupTopInviter> $top_inviters Info about most active group inviters
 * @param list<Type\User> $users Info about users mentioned in statistics
 */
final readonly class MegagroupStats implements \Bazzastyle\BazzaUserBot\Tl\Type\Stats\MegagroupStats
{
    use ConstructorTrait;

    public const TL = 'stats.megagroupStats';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsDateRangeDays $period,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $members,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $messages,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $viewers,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev $posters,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $growth_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $members_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $new_members_by_source_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $languages_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $messages_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $actions_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $top_hours_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $weekdays_graph,
        public array $top_posters,
        public array $top_admins,
        public array $top_inviters,
        public array $users,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            period: Hydrator::object($data['period'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsDateRangeDays::class),
            members: Hydrator::object($data['members'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            messages: Hydrator::object($data['messages'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            viewers: Hydrator::object($data['viewers'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            posters: Hydrator::object($data['posters'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsAbsValueAndPrev::class),
            growth_graph: Hydrator::object($data['growth_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            members_graph: Hydrator::object($data['members_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            new_members_by_source_graph: Hydrator::object($data['new_members_by_source_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            languages_graph: Hydrator::object($data['languages_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            messages_graph: Hydrator::object($data['messages_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            actions_graph: Hydrator::object($data['actions_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            top_hours_graph: Hydrator::object($data['top_hours_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            weekdays_graph: Hydrator::object($data['weekdays_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            top_posters: Hydrator::list($data['top_posters'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StatsGroupTopPoster::class),
            top_admins: Hydrator::list($data['top_admins'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StatsGroupTopAdmin::class),
            top_inviters: Hydrator::list($data['top_inviters'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\StatsGroupTopInviter::class),
            users: Hydrator::list($data['users'] ?? [], \Bazzastyle\BazzaUserBot\Tl\Type\User::class),
        );
    }
}
