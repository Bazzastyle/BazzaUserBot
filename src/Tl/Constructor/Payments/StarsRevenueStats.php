<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Star revenue statistics, see here » for more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starsRevenueStats.html
 *
 * @param Type\StatsGraph $revenue_graph Star revenue graph (number of earned stars)
 * @param Type\StarsRevenueStatus $status Current balance, current withdrawable balance and overall
 *     earned Telegram Stars
 * @param float $usd_rate Current conversion rate of Telegram Stars to USD
 * @param Type\StatsGraph|null $top_hours_graph For ad revenue statistics, ad impressions graph
 */
final readonly class StarsRevenueStats implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueStats
{
    use ConstructorTrait;

    public const TL = 'payments.starsRevenueStats';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $revenue_graph,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsRevenueStatus $status,
        public float $usd_rate,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph $top_hours_graph = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            revenue_graph: Hydrator::object($data['revenue_graph'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class),
            status: Hydrator::object($data['status'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsRevenueStatus::class),
            usd_rate: (float) ($data['usd_rate'] ?? 0),
            top_hours_graph: isset($data['top_hours_graph']) ? Hydrator::object($data['top_hours_graph'], \Bazzastyle\BazzaUserBot\Tl\Type\StatsGraph::class) : null,
        );
    }
}
