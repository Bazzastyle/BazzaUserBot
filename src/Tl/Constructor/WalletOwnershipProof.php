<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * walletOwnershipProof attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/walletOwnershipProof.html
 *
 * @param int $timestamp
 * @param string $signature
 */
final readonly class WalletOwnershipProof implements \Bazzastyle\BazzaUserBot\Tl\Type\WalletOwnershipProof
{
    use ConstructorTrait;

    public const TL = 'walletOwnershipProof';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $timestamp,
        public string $signature,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            timestamp: (int) ($data['timestamp'] ?? 0),
            signature: (string) ($data['signature'] ?? ''),
        );
    }
}
