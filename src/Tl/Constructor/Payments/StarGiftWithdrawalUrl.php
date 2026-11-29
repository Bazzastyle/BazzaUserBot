<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * A URL that can be used to import the exported NFT on Fragment.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftWithdrawalUrl.html
 *
 * @param string $url The URL to open.
 */
final readonly class StarGiftWithdrawalUrl implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftWithdrawalUrl
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftWithdrawalUrl';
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
