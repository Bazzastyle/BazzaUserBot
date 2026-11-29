<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor\Wallet;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * wallet.cardSticker attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/wallet.cardSticker.html
 *
 * @param Type\MediaAreaCoordinates $coordinates
 * @param Type\Wallet\NftItem $nft
 */
final readonly class CardSticker implements \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\CardSticker
{
    use ConstructorTrait;

    public const TL = 'wallet.cardSticker';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem $nft,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            nft: Hydrator::object($data['nft'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\Wallet\NftItem::class),
        );
    }
}
