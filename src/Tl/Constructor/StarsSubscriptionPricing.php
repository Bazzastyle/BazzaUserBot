<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Pricing of a Telegram Star subscription ».
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/starsSubscriptionPricing.html
 *
 * @param int $period The user should pay `amount` stars every `period` seconds to gain and maintain
 *     access to the channel. Currently the only allowed subscription period is
 *     `30*24*60*60`, i.e. the user will be debited amount stars every month.
 * @param int $amount Price of the subscription in Telegram Stars.
 */
final readonly class StarsSubscriptionPricing implements \Bazzastyle\BazzaUserBot\Tl\Type\StarsSubscriptionPricing
{
    use ConstructorTrait;

    public const TL = 'starsSubscriptionPricing';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $period,
        public int $amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            period: (int) ($data['period'] ?? 0),
            amount: (int) ($data['amount'] ?? 0),
        );
    }
}
