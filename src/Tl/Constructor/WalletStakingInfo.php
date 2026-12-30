<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletStakingInfo attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletStakingInfo.html
 *
 * @param float $apr
 * @param int $staked
 * @param int $available
 * @param int $pending_ton
 * @param int $round_closes_at
 * @param bool $halted
 * @param bool $deposits_closed
 * @param int|null $daily_profit
 * @param int|null $monthly_profit
 * @param int|null $earned_total
 */
final readonly class WalletStakingInfo implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\StakingInfo
{
    use ConstructorTrait;

    public const TL = 'walletStakingInfo';
    public const FLAG_TRUE = ['halted', 'deposits_closed'];

    public function __construct(
        public float $apr,
        public int $staked,
        public int $available,
        public int $pending_ton,
        public int $round_closes_at,
        public bool $halted = false,
        public bool $deposits_closed = false,
        public ?int $daily_profit = null,
        public ?int $monthly_profit = null,
        public ?int $earned_total = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            apr: (float) ($data['apr'] ?? 0),
            staked: (int) ($data['staked'] ?? 0),
            available: (int) ($data['available'] ?? 0),
            pending_ton: (int) ($data['pending_ton'] ?? 0),
            round_closes_at: (int) ($data['round_closes_at'] ?? 0),
            halted: (bool) ($data['halted'] ?? false),
            deposits_closed: (bool) ($data['deposits_closed'] ?? false),
            daily_profit: isset($data['daily_profit']) ? (int) $data['daily_profit'] : null,
            monthly_profit: isset($data['monthly_profit']) ? (int) $data['monthly_profit'] : null,
            earned_total: isset($data['earned_total']) ? (int) $data['earned_total'] : null,
        );
    }
}
