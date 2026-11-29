<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains info about a prepaid giveaway ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/prepaidGiveaway.html
 *
 * @param int $id Prepaid giveaway ID.
 * @param int $months Duration in months of each gifted [Telegram
 *     Premium](https://core.telegram.org/api/premium) subscription.
 * @param int $quantity Number of given away [Telegram
 *     Premium](https://core.telegram.org/api/premium) subscriptions.
 * @param int $date Payment date.
 */
final readonly class PrepaidGiveaway implements \Bazzastyle\BazzaUserBot\Tl\Type\PrepaidGiveaway
{
    use ConstructorTrait;

    public const TL = 'prepaidGiveaway';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $id,
        public int $months,
        public int $quantity,
        public int $date,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            months: (int) ($data['months'] ?? 0),
            quantity: (int) ($data['quantity'] ?? 0),
            date: (int) ($data['date'] ?? 0),
        );
    }
}
