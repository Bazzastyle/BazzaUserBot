<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletOnchainGiftActionOfferAccept attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletOnchainGiftActionOfferAccept.html
 *
 * @param string $offer_address
 * @param string $counterparty_address
 * @param int $price
 * @param int $service_fee
 * @param bool $buyer
 */
final readonly class WalletOnchainGiftActionOfferAccept implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletOnchainGiftAction
{
    use ConstructorTrait;

    public const TL = 'walletOnchainGiftActionOfferAccept';
    public const FLAG_TRUE = ['buyer'];

    public function __construct(
        public string $offer_address,
        public string $counterparty_address,
        public int $price,
        public int $service_fee,
        public bool $buyer = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offer_address: (string) ($data['offer_address'] ?? ''),
            counterparty_address: (string) ($data['counterparty_address'] ?? ''),
            price: (int) ($data['price'] ?? 0),
            service_fee: (int) ($data['service_fee'] ?? 0),
            buyer: (bool) ($data['buyer'] ?? false),
        );
    }
}
