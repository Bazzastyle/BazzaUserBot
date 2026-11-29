<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a prepaid Telegram Star giveaway ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/prepaidStarsGiveaway.html
 *
 * @param int $id Prepaid giveaway ID.
 * @param int $stars Number of given away [Telegram Stars »](https://core.telegram.org/api/stars)
 * @param int $quantity Number of giveaway winners
 * @param int $boosts Number of boosts the channel will gain by launching the giveaway.
 * @param int $date When was the giveaway paid for
 */
final readonly class PrepaidStarsGiveaway implements \Bazzastyle\BazzaUserBot\Tl\Type\PrepaidGiveaway
{
    use ConstructorTrait;

    public const TL = 'prepaidStarsGiveaway';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $stars,
        public int $quantity,
        public int $boosts,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            stars: (int) ($data['stars'] ?? 0),
            quantity: (int) ($data['quantity'] ?? 0),
            boosts: (int) ($data['boosts'] ?? 0),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
