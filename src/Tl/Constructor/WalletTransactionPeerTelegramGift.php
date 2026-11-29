<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletTransactionPeerTelegramGift attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletTransactionPeerTelegramGift.html
 *
 * @param bool $own_profile
 */
final readonly class WalletTransactionPeerTelegramGift implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'walletTransactionPeerTelegramGift';
    public const FLAG_TRUE = ['own_profile'];

    public function __construct(
        public bool $own_profile = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            own_profile: (bool) ($data['own_profile'] ?? false),
        );
    }
}
