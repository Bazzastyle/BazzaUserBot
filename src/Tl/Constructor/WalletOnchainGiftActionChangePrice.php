<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletOnchainGiftActionChangePrice attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletOnchainGiftActionChangePrice.html
 *
 * @param int $new_price
 * @param int|null $old_price
 */
final readonly class WalletOnchainGiftActionChangePrice implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletOnchainGiftAction
{
    use ConstructorTrait;

    public const TL = 'walletOnchainGiftActionChangePrice';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $new_price,
        public ?int $old_price = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            new_price: (int) ($data['new_price'] ?? 0),
            old_price: isset($data['old_price']) ? (int) $data['old_price'] : null,
        );
    }
}
