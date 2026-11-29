<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletOnchainGiftActionOfferCreate attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletOnchainGiftActionOfferCreate.html
 *
 * @param string $offer_address
 * @param int $price
 * @param int $amount
 * @param int $service_fee
 * @param string|null $counterparty_address
 * @param int|null $expires_at
 */
final readonly class WalletOnchainGiftActionOfferCreate implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletOnchainGiftAction
{
    use ConstructorTrait;

    public const TL = 'walletOnchainGiftActionOfferCreate';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $offer_address,
        public int $price,
        public int $amount,
        public int $service_fee,
        public ?string $counterparty_address = null,
        public ?int $expires_at = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offer_address: (string) ($data['offer_address'] ?? ''),
            price: (int) ($data['price'] ?? 0),
            amount: (int) ($data['amount'] ?? 0),
            service_fee: (int) ($data['service_fee'] ?? 0),
            counterparty_address: isset($data['counterparty_address']) ? (string) $data['counterparty_address'] : null,
            expires_at: isset($data['expires_at']) ? (int) $data['expires_at'] : null,
        );
    }
}
