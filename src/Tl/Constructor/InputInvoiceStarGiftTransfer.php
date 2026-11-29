<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to pay to transfer a collectible gift to another peer, see the gifts » documentation for
 *     more info.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStarGiftTransfer.html
 *
 * @param Type\InputSavedStarGift $stargift The identifier of the received gift
 * @param Type\InputPeer $to_id The destination peer
 */
final readonly class InputInvoiceStarGiftTransfer implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStarGiftTransfer';
    public const FLAG_TRUE = [];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift $stargift,
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer $to_id,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stargift: Hydrator::object($data['stargift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift::class),
            to_id: Hydrator::object($data['to_id'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputPeer::class),
        );
    }
}
