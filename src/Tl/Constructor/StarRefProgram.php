<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Indo about an affiliate program offered by a bot
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starRefProgram.html
 *
 * @param int $bot_id ID of the bot that offers the program
 * @param int $commission_permille An affiliate gets a commission of
 *     [starRefProgram](https://docs.madelineproto.xyz/API_docs/constructors/starRefProgram.html).`commission_permille`‰
 *     [Telegram Stars](https://core.telegram.org/api/stars) for every
 *     mini app transaction made by users they refer
 * @param int|null $duration_months An affiliate gets a commission for every mini app transaction
 *     made by users they refer, for `duration_months` months after a
 *     referral link is imported, starting the bot for the first time
 * @param int|null $end_date Point in time (Unix timestamp) when the affiliate program will be
 *     closed (optional, if not set the affiliate program isn't scheduled to
 *     be closed)
 * @param Type\StarsAmount|null $daily_revenue_per_user The amount of daily revenue per user in
 *     Telegram Stars of the bot that created the
 *     affiliate program. To obtain the
 *     approximated revenue per referred user,
 *     multiply this value by `commission_permille`
 *     and divide by `1000`.
 */
final readonly class StarRefProgram implements \Bazzastyle\BazzaUserBot\Tl\Type\StarRefProgram
{
    use ConstructorTrait;

    public const TL = 'starRefProgram';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $bot_id,
        public int $commission_permille,
        public ?int $duration_months = null,
        public ?int $end_date = null,
        public ?\Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount $daily_revenue_per_user = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bot_id: (int) ($data['bot_id'] ?? 0),
            commission_permille: (int) ($data['commission_permille'] ?? 0),
            duration_months: isset($data['duration_months']) ? (int) $data['duration_months'] : null,
            end_date: isset($data['end_date']) ? (int) $data['end_date'] : null,
            daily_revenue_per_user: isset($data['daily_revenue_per_user']) ? Hydrator::object($data['daily_revenue_per_user'], \Bazzastyle\BazzaUserBot\Tl\Type\StarsAmount::class) : null,
        );
    }
}
