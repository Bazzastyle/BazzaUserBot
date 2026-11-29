<?php

declare(strict_types=1);

namespace Bazzastyle\BazzaUserBot\Tl\Constructor;

use Bazzastyle\BazzaUserBot\Tl\Support\ConstructorTrait;
use Bazzastyle\BazzaUserBot\Tl\Support\Hydrator;

/**
 * AUTO-GENERATED — DO NOT EDIT BY HAND. Regenerate with: php tools/generate-tl.php
 *
 * Used to pay to upgrade a Gift to a collectible gift, see the collectible gifts » documentation
 *     for more info on the full flow.
 *
 * @see https://docs.madelineproto.xyz/API_docs/constructors/inputInvoiceStarGiftUpgrade.html
 *
 * @param Type\InputSavedStarGift $stargift The identifier of the received gift to upgrade.
 * @param bool $keep_original_details Set this flag to keep the original gift text, sender and
 *     receiver in the upgraded gift as a
 *     [starGiftAttributeOriginalDetails](https://docs.madelineproto.xyz/API_docs/constructors/starGiftAttributeOriginalDetails.html)
 *     attribute.
 */
final readonly class InputInvoiceStarGiftUpgrade implements \Bazzastyle\BazzaUserBot\Tl\Type\InputInvoice
{
    use ConstructorTrait;

    public const TL = 'inputInvoiceStarGiftUpgrade';
    public const FLAG_TRUE = ['keep_original_details'];

    public function __construct(
        public \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift $stargift,
        public bool $keep_original_details = false,
    ) {
    }

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            stargift: Hydrator::object($data['stargift'] ?? null, \Bazzastyle\BazzaUserBot\Tl\Type\InputSavedStarGift::class),
            keep_original_details: (bool) ($data['keep_original_details'] ?? false),
        );
    }
}
