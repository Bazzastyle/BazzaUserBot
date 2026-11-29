<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Info about an active affiliate program we have with a Mini App
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/connectedBotStarRef.html
 *
 * @param string $url [Referral link](https://core.telegram.org/api/links#referral-links) to be
 *     shared
 * @param int $date When did we affiliate with `bot_id`
 * @param int $bot_id ID of the mini app that created the affiliate program
 * @param int $commission_permille The number of Telegram Stars received by the affiliate for each
 *     1000 Telegram Stars received by `bot_id`
 * @param int $participants The number of users that used the affiliate program
 * @param int $revenue The number of Telegram Stars that were earned by the affiliate program
 * @param bool $revoked If set, this affiliation was revoked by the affiliate using
 *     [payments.editConnectedStarRefBot](https://docs.madelineproto.xyz/API_docs/methods/payments.editConnectedStarRefBot.html),
 *     or by the affiliation program owner using
 *     [bots.updateStarRefProgram](https://docs.madelineproto.xyz/API_docs/methods/bots.updateStarRefProgram.html)
 * @param int|null $duration_months Number of months the program will be active; if not set, there
 *     is no expiration date.
 */
final readonly class ConnectedBotStarRef implements \Bazzastyle\BazzaUserBot\Tl\Type\ConnectedBotStarRef
{
    use ConstructorTrait;

    public const TL = 'connectedBotStarRef';
    public const FLAG_TRUE = ['revoked'];

    public function __construct(
        public string $url,
        public int $date,
        public int $bot_id,
        public int $commission_permille,
        public int $participants,
        public int $revenue,
        public bool $revoked = false,
        public ?int $duration_months = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            date: (int) ($data['date'] ?? 0),
            bot_id: (int) ($data['bot_id'] ?? 0),
            commission_permille: (int) ($data['commission_permille'] ?? 0),
            participants: (int) ($data['participants'] ?? 0),
            revenue: (int) ($data['revenue'] ?? 0),
            revoked: (bool) ($data['revoked'] ?? false),
            duration_months: isset($data['duration_months']) ? (int) $data['duration_months'] : null,
        );
    }
}
