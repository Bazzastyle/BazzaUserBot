<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletTransactionPeerChannel attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletTransactionPeerChannel.html
 *
 * @param int $channel_id
 * @param string $address
 * @param string|null $domain
 */
final readonly class WalletTransactionPeerChannel implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'walletTransactionPeerChannel';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $channel_id,
        public string $address,
        public ?string $domain = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channel_id: (int) ($data['channel_id'] ?? 0),
            address: (string) ($data['address'] ?? ''),
            domain: isset($data['domain']) ? (string) $data['domain'] : null,
        );
    }
}
