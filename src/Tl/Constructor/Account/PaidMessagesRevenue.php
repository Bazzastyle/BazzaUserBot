<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Account;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Total number of non-refunded Telegram Stars a user has spent on sending us messages either
 *     directly or through a channel, see here » for more info on paid messages.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/account.paidMessagesRevenue.html
 *
 * @param int $stars_amount Amount in [Stars](https://core.telegram.org/api/stars).
 */
final readonly class PaidMessagesRevenue implements \Bazzastyle\BazzaUserBot\Tl\Type\Account\PaidMessagesRevenue
{
    use ConstructorTrait;

    public const TL = 'account.paidMessagesRevenue';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $stars_amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stars_amount: (int) ($data['stars_amount'] ?? 0),
        );
    }
}
