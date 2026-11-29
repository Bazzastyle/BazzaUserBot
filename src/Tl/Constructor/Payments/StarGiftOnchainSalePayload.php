<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Payments;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * payments.starGiftOnchainSalePayload attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/payments.starGiftOnchainSalePayload.html
 *
 * @param string $nft_address
 * @param int $amount
 * @param string $payload
 * @param bool $gasless_available
 */
final readonly class StarGiftOnchainSalePayload implements \Bazzastyle\BazzaUserBot\Tl\Type\Payments\StarGiftOnchainSalePayload
{
    use ConstructorTrait;

    public const TL = 'payments.starGiftOnchainSalePayload';
    public const FLAG_TRUE = ['gasless_available'];

    public function __construct(
        public string $nft_address,
        public int $amount,
        public string $payload,
        public bool $gasless_available = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            nft_address: (string) ($data['nft_address'] ?? ''),
            amount: (int) ($data['amount'] ?? 0),
            payload: (string) ($data['payload'] ?? ''),
            gasless_available: (bool) ($data['gasless_available'] ?? false),
        );
    }
}
