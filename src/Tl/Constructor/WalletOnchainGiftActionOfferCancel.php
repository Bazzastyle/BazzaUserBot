<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletOnchainGiftActionOfferCancel attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletOnchainGiftActionOfferCancel.html
 *
 * @param string $offer_address
 * @param int $refund_amount
 * @param string|null $counterparty_address
 * @param int|null $price
 * @param int|null $fine
 */
final readonly class WalletOnchainGiftActionOfferCancel implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletOnchainGiftAction
{
    use ConstructorTrait;

    public const TL = 'walletOnchainGiftActionOfferCancel';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $offer_address,
        public int $refund_amount,
        public ?string $counterparty_address = null,
        public ?int $price = null,
        public ?int $fine = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            offer_address: (string) ($data['offer_address'] ?? ''),
            refund_amount: (int) ($data['refund_amount'] ?? 0),
            counterparty_address: isset($data['counterparty_address']) ? (string) $data['counterparty_address'] : null,
            price: isset($data['price']) ? (int) $data['price'] : null,
            fine: isset($data['fine']) ? (int) $data['fine'] : null,
        );
    }
}
