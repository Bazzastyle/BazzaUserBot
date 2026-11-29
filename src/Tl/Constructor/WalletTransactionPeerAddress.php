<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletTransactionPeerAddress attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletTransactionPeerAddress.html
 *
 * @param string $address
 * @param string|null $domain
 */
final readonly class WalletTransactionPeerAddress implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletTransactionPeer
{
    use ConstructorTrait;

    public const TL = 'walletTransactionPeerAddress';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $address,
        public ?string $domain = null,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            address: (string) ($data['address'] ?? ''),
            domain: isset($data['domain']) ? (string) $data['domain'] : null,
        );
    }
}
