<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftDepositPayload attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftDepositPayload.html
 *
 * @param string $nft_address
 * @param string $payload
 * @param int $amount
 */
final readonly class StarGiftDepositPayload implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftDepositPayload
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftDepositPayload';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $nft_address,
        public string $payload,
        public int $amount,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            nft_address: (string) ($data['nft_address'] ?? ''),
            payload: (string) ($data['payload'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
        );
    }
}
