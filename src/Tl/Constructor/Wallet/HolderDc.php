<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.holderDc attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.holderDc.html
 *
 * @param int $dc
 * @param string $public_key
 */
final readonly class HolderDc implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\HolderDc
{
    use ConstructorTrait;

    public const TL = 'wallet.holderDc';
    public const FLAG_TRUE = [];

    public function __construct(
        public int $dc,
        public string $public_key,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            dc: (int) ($data['dc'] ?? 0),
            public_key: (string) ($data['public_key'] ?? ''),
        );
    }
}
