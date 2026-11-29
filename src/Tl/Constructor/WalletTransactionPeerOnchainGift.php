<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletTransactionPeerOnchainGift attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletTransactionPeerOnchainGift.html
 *
 * @param Type\WalletOnchainGiftAction $action
 */
final readonly class WalletTransactionPeerOnchainGift implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'walletTransactionPeerOnchainGift';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\WalletOnchainGiftAction $action,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            action: Hydrator::object($data['action'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\WalletOnchainGiftAction::class),
        );
    }
}
