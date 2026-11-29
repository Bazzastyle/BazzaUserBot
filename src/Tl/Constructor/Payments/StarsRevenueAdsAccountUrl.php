<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Contains a URL leading to a page where the user will be able to place ads for the channel/bot,
 *     paying using Telegram Stars.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starsRevenueAdsAccountUrl.html
 *
 * @param string $url URL to open.
 */
final readonly class StarsRevenueAdsAccountUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarsRevenueAdsAccountUrl
{
    use ConstructorTrait;

    public const TL = 'payments.starsRevenueAdsAccountUrl';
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
