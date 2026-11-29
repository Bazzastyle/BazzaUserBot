<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A giveaway has ended.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.giveawayInfoResults.html
 *
 * @param int $start_date Start date of the giveaway
 * @param int $finish_date End date of the giveaway. May be bigger than the end date specified in
 *     parameters of the giveaway.
 * @param int $winners_count Number of winners in the giveaway
 * @param bool $winner Whether we're one of the winners of this giveaway.
 * @param bool $refunded Whether the giveaway was canceled and was fully refunded.
 * @param string|null $gift_code_slug If we're one of the winners of this giveaway, contains the
 *     [Premium gift
 *     code](https://core.telegram.org/api/links#premium-giftcode-links),
 *     see [here »](https://core.telegram.org/api/giveaways) for
 *     more info on the full giveaway flow.
 * @param int|null $stars_prize If we're one of the winners of this [Telegram Star
 *     giveaway](https://core.telegram.org/api/giveaways#star-giveaways),
 *     the number [Telegram Stars](https://core.telegram.org/api/stars) we
 *     won.
 * @param int|null $activated_count Number of winners, which activated their [gift
 *     codes](https://core.telegram.org/api/links#premium-giftcode-links).
 */
final readonly class GiveawayInfoResults implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\GiveawayInfo
{
    use ConstructorTrait;

    public const TL = 'payments.giveawayInfoResults';
    public const FLAG_TRUE = ['winner', 'refunded'];

    public function __construct(
        public int $start_date,
        public int $finish_date,
        public int $winners_count,
        public bool $winner = false,
        public bool $refunded = false,
        public ?string $gift_code_slug = null,
        public ?int $stars_prize = null,
        public ?int $activated_count = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            start_date: (int) ($data['start_date'] ?? 0),
            finish_date: (int) ($data['finish_date'] ?? 0),
            winners_count: (int) ($data['winners_count'] ?? 0),
            winner: (bool) ($data['winner'] ?? false),
            refunded: (bool) ($data['refunded'] ?? false),
            gift_code_slug: isset($data['gift_code_slug']) ? (string) $data['gift_code_slug'] : null,
            stars_prize: isset($data['stars_prize']) ? (int) $data['stars_prize'] : null,
            activated_count: isset($data['activated_count']) ? (int) $data['activated_count'] : null,
        );
    }
}
