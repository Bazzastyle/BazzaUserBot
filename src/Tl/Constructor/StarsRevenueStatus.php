<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Describes Telegram Star revenue balances ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsRevenueStatus.html
 *
 * @param Type\StarsAmount $current_balance Amount of not-yet-withdrawn Telegram Stars.
 * @param Type\StarsAmount $available_balance Amount of withdrawable Telegram Stars.
 * @param Type\StarsAmount $overall_revenue Total amount of earned Telegram Stars.
 * @param bool $withdrawal_enabled If set, the user may
 *     [withdraw](https://core.telegram.org/api/stars#withdrawing-revenue)
 *     up to `available_balance` stars.
 * @param int|null $next_withdrawal_at Unixtime indicating when will withdrawal be available to the
 *     user. If not set, withdrawal can be started now.
 */
final readonly class StarsRevenueStatus implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsRevenueStatus
{
    use ConstructorTrait;

    public const TL = 'starsRevenueStatus';
    public const FLAG_TRUE = ['withdrawal_enabled'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $current_balance,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $available_balance,
        public \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $overall_revenue,
        public bool $withdrawal_enabled = false,
        public ?int $next_withdrawal_at = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            current_balance: Hydrator::object($data['current_balance'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
            available_balance: Hydrator::object($data['available_balance'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
            overall_revenue: Hydrator::object($data['overall_revenue'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class),
            withdrawal_enabled: (bool) ($data['withdrawal_enabled'] ?? false),
            next_withdrawal_at: isset($data['next_withdrawal_at']) ? (int) $data['next_withdrawal_at'] : null,
        );
    }
}
