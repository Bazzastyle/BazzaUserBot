<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.nftAttribute attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.nftAttribute.html
 *
 * @param string $trait_type
 * @param string $value
 */
final readonly class NftAttribute implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftAttribute
{
    use ConstructorTrait;

    public const TL = 'wallet.nftAttribute';
    public const FLAG_TRUE = [];

    public function __construct(
        public string $trait_type,
        public string $value,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            trait_type: (string) ($data['trait_type'] ?? ''),
            value: (string) ($data['value'] ?? ''),
        );
    }
}
