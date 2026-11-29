<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains the URL to use to withdraw Telegram Star revenue.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starsRevenueWithdrawalUrl.html
 *
 * @param string $url Contains the URL to use to [withdraw Telegram Star
 *     revenue](https://core.telegram.org/api/stars#withdrawing-revenue).
 */
final readonly class StarsRevenueWithdrawalUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueWithdrawalUrl
{
    use ConstructorTrait;

    public const TL = 'payments.starsRevenueWithdrawalUrl';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $url,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
        );
    }
}
