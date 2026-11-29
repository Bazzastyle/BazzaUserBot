<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * inputWalletCardSticker attributes, type and example
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputWalletCardSticker.html
 *
 * @param Type\MediaAreaCoordinates $coordinates
 * @param string $nft_address
 */
final readonly class InputWalletCardSticker implements \Bazzastyle\BazzaUserBot\Tl\Type\InputWalletCardSticker
{
    use ConstructorTrait;

    public const TL = 'inputWalletCardSticker';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates $coordinates,
        public string $nft_address,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            coordinates: Hydrator::object($data['coordinates'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\MediaAreaCoordinates::class),
            nft_address: (string) ($data['nft_address'] ?? ''),
        );
    }
}
